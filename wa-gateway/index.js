import http from 'node:http';
import path from 'node:path';
import { fileURLToPath } from 'node:url';
import makeWASocket, {
    DisconnectReason,
    fetchLatestBaileysVersion,
    useMultiFileAuthState,
} from '@whiskeysockets/baileys';
import pino from 'pino';
import qrcode from 'qrcode-terminal';

const __dirname = path.dirname(fileURLToPath(import.meta.url));
const PORT = Number(process.env.WA_PORT || 3001);
const HOST = process.env.WA_HOST || '127.0.0.1';
const API_TOKEN = process.env.WA_API_TOKEN || '';
const AUTH_DIR = path.join(__dirname, 'auth_info');

const logger = pino({ level: process.env.WA_LOG_LEVEL || 'silent' });

let sock = null;
let isConnected = false;

/**
 * Normalisasi nomor HP Indonesia ke format JID WhatsApp (<digits>@s.whatsapp.net).
 */
function toWhatsAppJid(rawTarget) {
    const trimmed = String(rawTarget || '').trim();
    if (!trimmed) {
        return null;
    }

    if (trimmed.endsWith('@s.whatsapp.net') || trimmed.endsWith('@g.us')) {
        return trimmed;
    }

    if (trimmed.endsWith('@c.us')) {
        return trimmed.replace(/@c\.us$/, '@s.whatsapp.net');
    }

    let digits = trimmed.replace(/\D+/g, '');
    if (!digits) {
        return null;
    }

    if (digits.startsWith('0')) {
        digits = `62${digits.slice(1)}`;
    } else if (!digits.startsWith('62') && digits.startsWith('8')) {
        digits = `62${digits}`;
    }

    return `${digits}@s.whatsapp.net`;
}

function sendJson(res, statusCode, payload) {
    res.writeHead(statusCode, { 'Content-Type': 'application/json' });
    res.end(JSON.stringify(payload));
}

function readJsonBody(req) {
    return new Promise((resolve, reject) => {
        let raw = '';
        req.on('data', (chunk) => {
            raw += chunk;
            if (raw.length > 1024 * 1024) {
                reject(new Error('Payload terlalu besar'));
                req.destroy();
            }
        });
        req.on('end', () => {
            try {
                resolve(raw ? JSON.parse(raw) : {});
            } catch {
                reject(new Error('Format JSON tidak valid'));
            }
        });
        req.on('error', reject);
    });
}

async function startWhatsApp() {
    const { state, saveCreds } = await useMultiFileAuthState(AUTH_DIR);
    const { version } = await fetchLatestBaileysVersion();

    sock = makeWASocket({
        version,
        auth: state,
        logger,
        browser: ['SIAP-BPS', 'Chrome', '1.0.0'],
        syncFullHistory: false,
    });

    sock.ev.on('creds.update', saveCreds);

    sock.ev.on('connection.update', (update) => {
        const { connection, lastDisconnect, qr } = update;

        if (qr) {
            console.log('\n[WA-Gateway] Scan QR code ini dengan WhatsApp di HP Anda:');
            qrcode.generate(qr, { small: true });
        }

        if (connection === 'open') {
            isConnected = true;
            console.log('[WA-Gateway] Terhubung ke WhatsApp! Siap mengirim pesan.');
        }

        if (connection === 'close') {
            isConnected = false;
            const statusCode = lastDisconnect?.error?.output?.statusCode;
            const shouldReconnect = statusCode !== DisconnectReason.loggedOut;

            console.log(
                `[WA-Gateway] Koneksi terputus (code: ${statusCode ?? 'unknown'}). ${
                    shouldReconnect ? 'Menghubungkan ulang...' : 'Session logged out. Hapus folder auth_info lalu jalankan ulang.'
                }`
            );

            if (shouldReconnect) {
                setTimeout(() => {
                    startWhatsApp().catch((err) => {
                        console.error('[WA-Gateway] Gagal reconnect:', err.message);
                    });
                }, 3000);
            }
        }
    });
}

const server = http.createServer(async (req, res) => {
    if (req.method === 'GET' && req.url === '/health') {
        return sendJson(res, 200, { ok: true, connected: isConnected });
    }

    if (req.method === 'POST' && req.url === '/send') {
        if (API_TOKEN) {
            const authHeader = req.headers.authorization || '';
            if (authHeader !== `Bearer ${API_TOKEN}`) {
                return sendJson(res, 401, { ok: false, error: 'Unauthorized' });
            }
        }

        if (!isConnected || !sock) {
            return sendJson(res, 503, {
                ok: false,
                error: 'WhatsApp belum terhubung. Scan QR terlebih dahulu.',
            });
        }

        try {
            const body = await readJsonBody(req);
            const target = body.target ?? body.chatId ?? '';
            const message = body.message ?? body.text ?? '';
            const jid = toWhatsAppJid(target);

            if (!jid || !String(message).trim()) {
                return sendJson(res, 422, {
                    ok: false,
                    error: 'Field target dan message wajib diisi.',
                });
            }

            await sock.sendMessage(jid, { text: String(message) });
            return sendJson(res, 200, { ok: true, jid });
        } catch (err) {
            console.error('[WA-Gateway] Error kirim pesan:', err.message);
            return sendJson(res, 500, { ok: false, error: err.message });
        }
    }

    return sendJson(res, 404, { ok: false, error: 'Endpoint tidak ditemukan' });
});

server.listen(PORT, HOST, () => {
    console.log(`[WA-Gateway] HTTP server berjalan di http://${HOST}:${PORT}`);
    console.log(`[WA-Gateway] Endpoint kirim: POST http://${HOST}:${PORT}/send`);
});

startWhatsApp().catch((err) => {
    console.error('[WA-Gateway] Gagal memulai WhatsApp:', err);
    process.exit(1);
});

