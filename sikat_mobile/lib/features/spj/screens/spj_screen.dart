import 'package:flutter/material.dart';
import 'package:provider/provider.dart';
import '../../../core/utils/formatters.dart';
import '../../../shared/widgets/status_badge.dart';
import '../../dashboard/repositories/sikat_data_repository.dart';
import '../models/spj_model.dart';

class SpjScreen extends StatefulWidget {
  const SpjScreen({super.key});

  @override
  State<SpjScreen> createState() => _SpjScreenState();
}

class _SpjScreenState extends State<SpjScreen> {
  Future<List<SpjModel>>? _future;

  @override
  void initState() {
    super.initState();
    _reload();
  }

  void _reload() {
    setState(() {
      _future = context.read<SikatDataRepository>().fetchSpjList();
    });
  }

  void _showTimeline(SpjModel spj) async {
    final detail = await context.read<SikatDataRepository>().fetchSpjDetail(spj.id);
    if (!mounted) return;
    showModalBottomSheet(
      context: context,
      isScrollControlled: true,
      builder: (ctx) => DraggableScrollableSheet(
        expand: false,
        initialChildSize: 0.65,
        builder: (_, scrollController) => ListView(
          controller: scrollController,
          padding: const EdgeInsets.all(20),
          children: [
            Text(
              'Tracking SPJ: ${detail.nomorSpj}',
              style: const TextStyle(fontSize: 17, fontWeight: FontWeight.bold),
            ),
            const SizedBox(height: 6),
            Text('Status Saat Ini: ${detail.labelStatus}'),
            const Divider(height: 24),
            const Text(
              'Riwayat Status (Timeline)',
              style: TextStyle(fontWeight: FontWeight.bold),
            ),
            const SizedBox(height: 10),
            if (detail.histories.isEmpty)
              const Text('Belum ada riwayat perubahan status.')
            else
              ...detail.histories.map(
                (h) => ListTile(
                  contentPadding: EdgeInsets.zero,
                  leading: const Icon(Icons.check_circle_outline, color: Colors.teal),
                  title: Text(h.status.toUpperCase()),
                  subtitle: Text('${h.catatan ?? '-'}\nOleh: ${h.diprosesOlehNama ?? '-'} (${h.processedAt ?? '-'})'),
                  isThreeLine: true,
                ),
              ),
          ],
        ),
      ),
    );
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(title: const Text('Tracking SPJ / SPG')),
      body: RefreshIndicator(
        onRefresh: () async => _reload(),
        child: FutureBuilder<List<SpjModel>>(
          future: _future,
          builder: (context, snapshot) {
            if (snapshot.connectionState == ConnectionState.waiting) {
              return const Center(child: CircularProgressIndicator());
            }
            if (snapshot.hasError) {
              return Center(child: Text('Gagal memuat SPJ: ${snapshot.error}'));
            }
            final items = snapshot.data ?? [];
            if (items.isEmpty) {
              return const Center(child: Text('Belum ada pengajuan SPJ.'));
            }
            return ListView.builder(
              padding: const EdgeInsets.all(16),
              itemCount: items.length,
              itemBuilder: (context, i) {
                final spj = items[i];
                return Card(
                  margin: const EdgeInsets.only(bottom: 12),
                  child: ListTile(
                    onTap: () => _showTimeline(spj),
                    title: Text(
                      spj.nomorSpj,
                      style: const TextStyle(fontWeight: FontWeight.bold),
                    ),
                    subtitle: Text(
                      'Jenis: ${spj.jenisSpj}\nDiajukan: ${spj.totalDiajukanFormatted ?? Formatters.rupiah(spj.totalDiajukan)}',
                    ),
                    isThreeLine: true,
                    trailing: StatusBadge(label: spj.labelStatus, statusKey: spj.status),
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
