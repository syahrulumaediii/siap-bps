import 'package:flutter/material.dart';
import 'package:provider/provider.dart';
import '../../../core/theme/app_theme.dart';
import '../../dashboard/repositories/sikat_data_repository.dart';
import '../models/notifikasi_model.dart';

class NotifikasiScreen extends StatefulWidget {
  const NotifikasiScreen({super.key});

  @override
  State<NotifikasiScreen> createState() => _NotifikasiScreenState();
}

class _NotifikasiScreenState extends State<NotifikasiScreen> {
  Future<List<NotifikasiModel>>? _future;

  @override
  void initState() {
    super.initState();
    _reload();
  }

  void _reload() {
    setState(() {
      _future = context.read<SikatDataRepository>().fetchNotifikasi();
    });
  }

  Future<void> _markAllRead() async {
    await context.read<SikatDataRepository>().markSemuaNotifikasiDibaca();
    _reload();
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(
        title: const Text('Notifikasi Saya'),
        actions: [
          TextButton(
            onPressed: _markAllRead,
            child: const Text(
              'Tandai Semua Dibaca',
              style: TextStyle(color: Colors.white, fontSize: 12),
            ),
          ),
        ],
      ),
      body: RefreshIndicator(
        onRefresh: () async => _reload(),
        child: FutureBuilder<List<NotifikasiModel>>(
          future: _future,
          builder: (context, snapshot) {
            if (snapshot.connectionState == ConnectionState.waiting) {
              return const Center(child: CircularProgressIndicator());
            }
            if (snapshot.hasError) {
              return Center(child: Text('Gagal memuat notifikasi: ${snapshot.error}'));
            }
            final items = snapshot.data ?? [];
            if (items.isEmpty) {
              return const Center(child: Text('Tidak ada notifikasi.'));
            }
            return ListView.builder(
              padding: const EdgeInsets.all(16),
              itemCount: items.length,
              itemBuilder: (context, i) {
                final n = items[i];
                return Card(
                  color: n.isRead ? Colors.white : Colors.blue.shade50,
                  margin: const EdgeInsets.only(bottom: 10),
                  child: ListTile(
                    leading: CircleAvatar(
                      backgroundColor: n.isRead
                          ? Colors.grey.shade200
                          : AppTheme.primaryBlue.withValues(alpha: 0.18),
                      foregroundColor: n.isRead ? Colors.grey : AppTheme.primaryBlue,
                      child: const Icon(Icons.notifications_outlined),
                    ),
                    title: Text(
                      n.judul,
                      style: TextStyle(
                        fontWeight: n.isRead ? FontWeight.w500 : FontWeight.bold,
                      ),
                    ),
                    subtitle: Text('${n.pesan}\n${n.waktuRelatif ?? ''}'),
                    isThreeLine: true,
                    onTap: () async {
                      if (!n.isRead) {
                        await context.read<SikatDataRepository>().markNotifikasiDibaca(n.id);
                        _reload();
                      }
                    },
                  ),
                );
              },
            );
          },
        ),
      ),
    );
  }
}
