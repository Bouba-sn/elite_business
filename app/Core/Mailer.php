<?php

declare(strict_types=1);

namespace App\Core;

/**
 * Dependency-free SMTP mailer (supports STARTTLS/SSL and AUTH LOGIN).
 * In local development, emails go to Mailpit (http://localhost:8025).
 * If sending fails, the email is written to storage/logs/mail.log.
 */
final class Mailer
{
    /** @var resource|null */
    private $socket = null;

    public function send(string $to, string $subject, string $html, ?string $toName = null): bool
    {
        $cfg = config('mail');
        if (!$cfg['enabled'] || empty($cfg['host'])) {
            $this->logMail($to, $subject, $html, 'disabled');
            return false;
        }
        try {
            $this->connect($cfg);
            $this->command('MAIL FROM:<' . $cfg['from_address'] . '>', [250]);
            $this->command('RCPT TO:<' . $to . '>', [250, 251]);
            $this->command('DATA', [354]);
            $this->write($this->buildMessage($cfg, $to, $toName, $subject, $html) . "\r\n.");
            $this->expect([250]);
            $this->command('QUIT', [221]);
            fclose($this->socket);
            $this->socket = null;
            return true;
        } catch (\Throwable $e) {
            Logger::error('Mail error: ' . $e->getMessage(), ['to' => $to, 'subject' => $subject]);
            $this->logMail($to, $subject, $html, 'failed');
            if (is_resource($this->socket)) {
                fclose($this->socket);
            }
            $this->socket = null;
            return false;
        }
    }

    private function connect(array $cfg): void
    {
        $host = $cfg['encryption'] === 'ssl' ? 'ssl://' . $cfg['host'] : $cfg['host'];
        $socket = @stream_socket_client($host . ':' . $cfg['port'], $errno, $errstr, 4);
        if (!$socket) {
            throw new \RuntimeException("Connexion SMTP impossible: $errstr ($errno)");
        }
        stream_set_timeout($socket, 4);
        $this->socket = $socket;
        $this->expect([220]);
        $domain = parse_url((string) config('app.url'), PHP_URL_HOST) ?: 'localhost';
        $this->command('EHLO ' . $domain, [250]);
        if ($cfg['encryption'] === 'tls') {
            $this->command('STARTTLS', [220]);
            if (!stream_socket_enable_crypto($this->socket, true, STREAM_CRYPTO_METHOD_TLSv1_2_CLIENT | STREAM_CRYPTO_METHOD_TLSv1_3_CLIENT)) {
                throw new \RuntimeException('Échec STARTTLS');
            }
            $this->command('EHLO ' . $domain, [250]);
        }
        if (!empty($cfg['username'])) {
            $this->command('AUTH LOGIN', [334]);
            $this->command(base64_encode($cfg['username']), [334]);
            $this->command(base64_encode((string) $cfg['password']), [235]);
        }
    }

    private function buildMessage(array $cfg, string $to, ?string $toName, string $subject, string $html): string
    {
        $boundary = 'b' . bin2hex(random_bytes(12));
        $text = trim(html_entity_decode(strip_tags(preg_replace('#<(br|/p|/h\d|/tr)[^>]*>#i', "\n", $html)), ENT_QUOTES, 'UTF-8'));
        $encode = static fn (string $s) => '=?UTF-8?B?' . base64_encode($s) . '?=';
        $headers = [
            'Date: ' . date('r'),
            'From: ' . $encode($cfg['from_name']) . ' <' . $cfg['from_address'] . '>',
            'To: ' . ($toName ? $encode($toName) . ' ' : '') . '<' . $to . '>',
            'Subject: ' . $encode($subject),
            'Message-ID: <' . bin2hex(random_bytes(16)) . '@' . (explode('@', $cfg['from_address'])[1] ?? 'localhost') . '>',
            'MIME-Version: 1.0',
            'Content-Type: multipart/alternative; boundary="' . $boundary . '"',
        ];
        $body = "--$boundary\r\nContent-Type: text/plain; charset=UTF-8\r\nContent-Transfer-Encoding: base64\r\n\r\n"
            . chunk_split(base64_encode($text))
            . "--$boundary\r\nContent-Type: text/html; charset=UTF-8\r\nContent-Transfer-Encoding: base64\r\n\r\n"
            . chunk_split(base64_encode($html))
            . "--$boundary--";
        return implode("\r\n", $headers) . "\r\n\r\n" . $body;
    }

    private function command(string $cmd, array $codes): string
    {
        $this->write($cmd);
        return $this->expect($codes);
    }

    private function write(string $data): void
    {
        fwrite($this->socket, $data . "\r\n");
    }

    private function expect(array $codes): string
    {
        $response = '';
        while (($line = fgets($this->socket, 515)) !== false) {
            $response .= $line;
            if (isset($line[3]) && $line[3] === ' ') {
                break;
            }
        }
        $code = (int) substr($response, 0, 3);
        if (!in_array($code, $codes, true)) {
            throw new \RuntimeException('Réponse SMTP inattendue: ' . trim($response));
        }
        return $response;
    }

    private function logMail(string $to, string $subject, string $html, string $reason): void
    {
        $logDir = BASE_PATH . '/storage/logs';
        if (!is_dir($logDir)) {
            @mkdir($logDir, 0775, true);
        }
        @file_put_contents(
            $logDir . '/mail.log',
            sprintf("[%s] (%s) To: %s | Subject: %s\n%s\n\n", date('Y-m-d H:i:s'), $reason, $to, $subject, strip_tags($html)),
            FILE_APPEND | LOCK_EX
        );
    }
}
