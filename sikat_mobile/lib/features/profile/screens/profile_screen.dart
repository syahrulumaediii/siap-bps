import 'package:flutter/material.dart';
import 'package:provider/provider.dart';
import '../../auth/providers/auth_provider.dart';
import '../../cuti/screens/cuti_screen.dart';
import '../../disposisi/screens/disposisi_screen.dart';
import '../../notifikasi/screens/notifikasi_screen.dart';
import '../../spj/screens/spj_screen.dart';
import '../../sppd/screens/sppd_screen.dart';
import '../../surat/screens/surat_screen.dart';

class ProfileScreen extends StatefulWidget {
  const ProfileScreen({super.key});

  @override
  State<ProfileScreen> createState() => _ProfileScreenState();
}

class _ProfileScreenState extends State<ProfileScreen> {
  bool _notifEmail = true;
  bool _notifWa = true;
  late TextEditingController _waController;

  @override
  void initState() {
    super.initState();
    final user = context.read<AuthProvider>().user;
    _notifEmail = user?.notifEmailAktif ?? true;
    _notifWa = user?.notifWhatsappAktif ?? true;
    _waController = TextEditingController(text: user?.nomorWhatsapp ?? '');
  }

  @override
  void dispose() {
    _waController.dispose();
    super.dispose();
  }

  Future<void> _savePreferensi() async {
    final auth = context.read<AuthProvider>();
    final messenger = ScaffoldMessenger.of(context);
    try {
      await auth.updatePreferensi(
        notifEmailAktif: _notifEmail,
        notifWhatsappAktif: _notifWa,
        nomorWhatsapp: _waController.text.trim(),
      );
      messenger.showSnackBar(
        const SnackBar(content: Text('Preferensi notifikasi berhasil disimpan.')),
      );
    } catch (e) {
      messenger.showSnackBar(
        SnackBar(content: Text('Gagal menyimpan preferensi: $e')),
      );
    }
  }

  Future<void> _showChangePasswordDialog() async {
    final currentCtrl = TextEditingController();
    final newCtrl = TextEditingController();
    final confirmCtrl = TextEditingController();
    final repo = context.read<AuthProvider>().authRepository;
    final messenger = ScaffoldMessenger.of(context);

    await showDialog<void>(
      context: context,
      builder: (ctx) => AlertDialog(
        title: const Text('Ubah Kata Sandi'),
        content: Column(
          mainAxisSize: MainAxisSize.min,
          children: [
            TextField(
              controller: currentCtrl,
              obscureText: true,
              decoration: const InputDecoration(labelText: 'Kata Sandi Saat Ini'),
            ),
            const SizedBox(height: 10),
            TextField(
              controller: newCtrl,
              obscureText: true,
              decoration: const InputDecoration(labelText: 'Kata Sandi Baru'),
            ),
            const SizedBox(height: 10),
            TextField(
              controller: confirmCtrl,
              obscureText: true,
              decoration: const InputDecoration(labelText: 'Konfirmasi Kata Sandi Baru'),
            ),
          ],
        ),
        actions: [
          TextButton(
            onPressed: () => Navigator.pop(ctx),
            child: const Text('Batal'),
          ),
          ElevatedButton(
            onPressed: () async {
              final nav = Navigator.of(ctx);
              try {
                await repo.updatePassword(
                  currentPassword: currentCtrl.text,
                  newPassword: newCtrl.text,
                  newPasswordConfirmation: confirmCtrl.text,
                );
                nav.pop();
                messenger.showSnackBar(
                  const SnackBar(content: Text('Kata sandi berhasil diperbarui.')),
                );
              } catch (e) {
                messenger.showSnackBar(
                  SnackBar(content: Text('Gagal mengubah kata sandi: $e')),
                );
              }
            },
            child: const Text('Simpan'),
          ),
        ],
      ),
    );
  }

  @override
  Widget build(BuildContext context) {
    final auth = context.watch<AuthProvider>();
    final user = auth.user;

    return ListView(
      padding: const EdgeInsets.all(16),
      children: [
        Card(
          child: Padding(
            padding: const EdgeInsets.all(16),
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                const Text(
                  'Data Pegawai (Read-Only)',
                  style: TextStyle(fontSize: 16, fontWeight: FontWeight.bold),
                ),
                const Divider(height: 20),
                Text('Nama: ${user?.nama ?? '-'}'),
                const SizedBox(height: 4),
                Text('NIP: ${user?.nip ?? '-'}'),
                const SizedBox(height: 4),
                Text('Email: ${user?.email ?? '-'}'),
                const SizedBox(height: 4),
                Text('Jabatan: ${user?.jabatan ?? '-'}'),
                const SizedBox(height: 4),
                Text('Tim Kerja: ${user?.timNama ?? '-'}'),
              ],
            ),
          ),
        ),
        const SizedBox(height: 14),
        Card(
          child: Column(
            children: [
              ListTile(
                leading: const Icon(Icons.flight_takeoff),
                title: const Text('SPPD Saya'),
                trailing: const Icon(Icons.chevron_right),
                onTap: () => Navigator.push(
                  context,
                  MaterialPageRoute(builder: (_) => const SppdScreen()),
                ),
              ),
              const Divider(height: 1),
              ListTile(
                leading: const Icon(Icons.receipt_long),
                title: const Text('Tracking SPJ / SPG'),
                trailing: const Icon(Icons.chevron_right),
                onTap: () => Navigator.push(
                  context,
                  MaterialPageRoute(builder: (_) => const SpjScreen()),
                ),
              ),
              const Divider(height: 1),
              ListTile(
                leading: const Icon(Icons.mail_outline),
                title: const Text('Surat Masuk & Keluar'),
                trailing: const Icon(Icons.chevron_right),
                onTap: () => Navigator.push(
                  context,
                  MaterialPageRoute(builder: (_) => const SuratScreen()),
                ),
              ),
              const Divider(height: 1),
              ListTile(
                leading: const Icon(Icons.assignment_ind_outlined),
                title: const Text('Disposisi Saya'),
                trailing: const Icon(Icons.chevron_right),
                onTap: () => Navigator.push(
                  context,
                  MaterialPageRoute(builder: (_) => const DisposisiScreen()),
                ),
              ),
              const Divider(height: 1),
              ListTile(
                leading: const Icon(Icons.beach_access_outlined),
                title: const Text('Cuti Saya'),
                trailing: const Icon(Icons.chevron_right),
                onTap: () => Navigator.push(
                  context,
                  MaterialPageRoute(builder: (_) => const CutiScreen()),
                ),
              ),
              const Divider(height: 1),
              ListTile(
                leading: const Icon(Icons.notifications_none),
                title: const Text('Notifikasi Saya'),
                trailing: const Icon(Icons.chevron_right),
                onTap: () => Navigator.push(
                  context,
                  MaterialPageRoute(builder: (_) => const NotifikasiScreen()),
                ),
              ),
            ],
          ),
        ),
        const SizedBox(height: 14),
        Card(
          child: Padding(
            padding: const EdgeInsets.all(16),
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.stretch,
              children: [
                const Text(
                  'Preferensi Notifikasi',
                  style: TextStyle(fontSize: 16, fontWeight: FontWeight.bold),
                ),
                SwitchListTile(
                  contentPadding: EdgeInsets.zero,
                  title: const Text('Notifikasi Email'),
                  value: _notifEmail,
                  onChanged: (v) => setState(() => _notifEmail = v),
                ),
                SwitchListTile(
                  contentPadding: EdgeInsets.zero,
                  title: const Text('Notifikasi WhatsApp'),
                  value: _notifWa,
                  onChanged: (v) => setState(() => _notifWa = v),
                ),
                TextField(
                  controller: _waController,
                  decoration: const InputDecoration(
                    labelText: 'Nomor WhatsApp',
                    hintText: '081234567890',
                  ),
                ),
                const SizedBox(height: 12),
                ElevatedButton(
                  onPressed: _savePreferensi,
                  child: const Text('Simpan Preferensi'),
                ),
              ],
            ),
          ),
        ),
        const SizedBox(height: 14),
        OutlinedButton.icon(
          onPressed: _showChangePasswordDialog,
          icon: const Icon(Icons.lock_reset),
          label: const Text('Ubah Kata Sandi'),
        ),
        const SizedBox(height: 10),
        ElevatedButton.icon(
          key: const Key('logout_button'),
          onPressed: () => auth.logout(),
          style: ElevatedButton.styleFrom(backgroundColor: Colors.red.shade700),
          icon: const Icon(Icons.logout),
          label: const Text('Keluar (Logout)'),
        ),
      ],
    );
  }
}
