import 'package:flutter/material.dart';
import 'package:provider/provider.dart';
import '../../../core/utils/formatters.dart';
import '../../../shared/widgets/status_badge.dart';
import '../../dashboard/repositories/sikat_data_repository.dart';
import '../models/disposisi_model.dart';

class DisposisiScreen extends StatefulWidget {
  const DisposisiScreen({super.key});

  @override
  State<DisposisiScreen> createState() => _DisposisiScreenState();
}

class _DisposisiScreenState extends State<DisposisiScreen> {
  Future<List<DisposisiModel>>? _future;

  @override
  void initState() {
    super.initState();
    _reload();
  }

  void _reload() {
    setState(() {
      _future = context.read<SikatDataRepository>().fetchDisposisiSaya();
    });
  }

  Future<void> _updateStatus(DisposisiModel d, String status) async {
    final repo = context.read<SikatDataRepository>();
    final messenger = ScaffoldMessenger.of(context);
    try {
      await repo.updateDisposisiStatus(d.id, status);
      _reload();
      messenger.showSnackBar(
        SnackBar(content: Text('Status disposisi diperbarui menjadi $status.')),
      );
    } catch (e) {
      messenger.showSnackBar(
        SnackBar(content: Text('Gagal memperbarui status: $e')),
      );
    }
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(title: const Text('Disposisi Saya')),
      body: RefreshIndicator(
        onRefresh: () async => _reload(),
        child: FutureBuilder<List<DisposisiModel>>(
          future: _future,
          builder: (context, snapshot) {
            if (snapshot.connectionState == ConnectionState.waiting) {
              return const Center(child: CircularProgressIndicator());
            }
            if (snapshot.hasError) {
              return Center(child: Text('Gagal memuat disposisi: ${snapshot.error}'));
            }
            final items = snapshot.data ?? [];
            if (items.isEmpty) {
              return const Center(child: Text('Tidak ada disposisi untuk Anda.'));
            }
            return ListView.builder(
              padding: const EdgeInsets.all(16),
              itemCount: items.length,
              itemBuilder: (context, i) {
                final d = items[i];
                return Card(
                  margin: const EdgeInsets.only(bottom: 12),
                  child: Padding(
                    padding: const EdgeInsets.all(14),
                    child: Column(
                      crossAxisAlignment: CrossAxisAlignment.start,
                      children: [
                        Row(
                          mainAxisAlignment: MainAxisAlignment.spaceBetween,
                          children: [
                            Expanded(
                              child: Text(
                                d.perihalSurat ?? 'Surat #${d.suratId}',
                                style: const TextStyle(fontWeight: FontWeight.bold),
                              ),
                            ),
                            StatusBadge(label: d.status.toUpperCase(), statusKey: d.status),
                          ],
                        ),
                        const SizedBox(height: 6),
                        Text('Instruksi: ${d.instruksi}'),
                        const SizedBox(height: 4),
                        Text(
                          'Dari: ${d.dariNama ?? '-'} • Batas: ${Formatters.dateIndo(d.batasWaktu)}',
                          style: TextStyle(fontSize: 12, color: Colors.grey.shade700),
                        ),
                        const SizedBox(height: 10),
                        Wrap(
                          spacing: 8,
                          children: [
                            if (d.status == 'baru')
                              OutlinedButton(
                                onPressed: () => _updateStatus(d, 'dibaca'),
                                child: const Text('Tandai Dibaca'),
                              ),
                            if (d.status == 'baru' || d.status == 'dibaca')
                              OutlinedButton(
                                onPressed: () => _updateStatus(d, 'diproses'),
                                child: const Text('Proses'),
                              ),
                            if (d.status != 'selesai')
                              ElevatedButton(
                                onPressed: () => _updateStatus(d, 'selesai'),
                                child: const Text('Selesai'),
                              ),
                          ],
                        ),
                      ],
                    ),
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
