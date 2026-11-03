import 'package:flutter/material.dart';
import 'package:provider/provider.dart';
import '../../../core/utils/formatters.dart';
import '../../../shared/widgets/status_badge.dart';
import '../../dashboard/repositories/sikat_data_repository.dart';
import '../models/sppd_model.dart';

class SppdScreen extends StatefulWidget {
  const SppdScreen({super.key});

  @override
  State<SppdScreen> createState() => _SppdScreenState();
}

class _SppdScreenState extends State<SppdScreen> {
  Future<List<SppdModel>>? _future;

  @override
  void initState() {
    super.initState();
    _reload();
  }

  void _reload() {
    setState(() {
      _future = context.read<SikatDataRepository>().fetchSppdList();
    });
  }

  Future<void> _submitSppd(SppdModel sppd) async {
    final repo = context.read<SikatDataRepository>();
    final messenger = ScaffoldMessenger.of(context);
    try {
      await repo.submitSppd(sppd.id);
      _reload();
      messenger.showSnackBar(
        const SnackBar(content: Text('SPPD berhasil diajukan.')),
      );
    } catch (e) {
      messenger.showSnackBar(
        SnackBar(content: Text('Gagal mengajukan SPPD: $e')),
      );
    }
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(title: const Text('SPPD Saya')),
      body: RefreshIndicator(
        onRefresh: () async => _reload(),
        child: FutureBuilder<List<SppdModel>>(
          future: _future,
          builder: (context, snapshot) {
            if (snapshot.connectionState == ConnectionState.waiting) {
              return const Center(child: CircularProgressIndicator());
            }
            if (snapshot.hasError) {
              return Center(child: Text('Gagal memuat SPPD: ${snapshot.error}'));
            }
            final items = snapshot.data ?? [];
            if (items.isEmpty) {
              return const Center(child: Text('Belum ada data SPPD.'));
            }
            return ListView.builder(
              padding: const EdgeInsets.all(16),
              itemCount: items.length,
              itemBuilder: (context, i) {
                final s = items[i];
                final canSubmit = s.status == 'draft' || s.status == 'revisi';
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
                                s.nomorSppd,
                                style: const TextStyle(
                                  fontWeight: FontWeight.bold,
                                  fontSize: 15,
                                ),
                              ),
                            ),
                            StatusBadge(label: s.labelStatus, statusKey: s.status),
                          ],
                        ),
                        const SizedBox(height: 6),
                        Text(s.maksudPerjalanan),
                        const SizedBox(height: 4),
                        Text(
                          '${s.kotaAsal} → ${s.kotaTujuan} (${Formatters.dateRange(s.tanggalBerangkat, s.tanggalKembali)})',
                          style: TextStyle(fontSize: 12, color: Colors.grey.shade700),
                        ),
                        const SizedBox(height: 6),
                        Text(
                          'Total Biaya: ${s.totalBiayaFormatted ?? Formatters.rupiah(s.totalBiaya)}',
                          style: const TextStyle(fontWeight: FontWeight.w600),
                        ),
                        if (canSubmit) ...[
                          const SizedBox(height: 10),
                          Align(
                            alignment: Alignment.centerRight,
                            child: ElevatedButton.icon(
                              onPressed: () => _submitSppd(s),
                              icon: const Icon(Icons.send_rounded, size: 16),
                              label: const Text('Ajukan SPPD'),
                            ),
                          ),
                        ],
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
