import 'package:flutter/material.dart';
import 'package:provider/provider.dart';
import '../../../core/utils/formatters.dart';
import '../../../shared/widgets/status_badge.dart';
import '../models/agenda_model.dart';
import '../providers/agenda_provider.dart';
import 'agenda_detail_screen.dart';
import 'agenda_form_screen.dart';

class AgendaListScreen extends StatefulWidget {
  final bool autoLoad;

  const AgendaListScreen({
    super.key,
    this.autoLoad = true,
  });

  @override
  State<AgendaListScreen> createState() => _AgendaListScreenState();
}

class _AgendaListScreenState extends State<AgendaListScreen> {
  @override
  void initState() {
    super.initState();
    if (widget.autoLoad) {
      WidgetsBinding.instance.addPostFrameCallback((_) {
        if (mounted) {
          context.read<AgendaProvider>().loadAgendas(page: 1);
        }
      });
    }
  }

  Future<void> _openCreateForm() async {
    final created = await Navigator.of(context).push<bool>(
      MaterialPageRoute(builder: (_) => const AgendaFormScreen()),
    );
    if (created == true && mounted) {
      context.read<AgendaProvider>().loadAgendas(page: 1);
    }
  }

  void _openDetail(AgendaModel agenda) {
    Navigator.of(context).push(
      MaterialPageRoute(
        builder: (_) => AgendaDetailScreen(initialAgenda: agenda),
      ),
    );
  }

  @override
  Widget build(BuildContext context) {
    final provider = context.watch<AgendaProvider>();

    return Scaffold(
      body: Column(
        children: [
          Container(
            color: Colors.white,
            padding: const EdgeInsets.symmetric(horizontal: 16, vertical: 10),
            child: Row(
              children: [
                Expanded(
                  child: DropdownButtonFormField<String?>(
                    initialValue: provider.filterStatus,
                    decoration: const InputDecoration(
                      labelText: 'Filter Status',
                      isDense: true,
                    ),
                    items: const [
                      DropdownMenuItem(value: null, child: Text('Semua Status')),
                      DropdownMenuItem(value: 'direncanakan', child: Text('Direncanakan')),
                      DropdownMenuItem(value: 'selesai', child: Text('Selesai')),
                      DropdownMenuItem(value: 'dibatalkan', child: Text('Dibatalkan')),
                    ],
                    onChanged: (val) {
                      provider.setFilters(
                        status: val,
                        tipeLokasi: provider.filterTipeLokasi,
                      );
                    },
                  ),
                ),
                const SizedBox(width: 10),
                Expanded(
                  child: DropdownButtonFormField<String?>(
                    initialValue: provider.filterTipeLokasi,
                    decoration: const InputDecoration(
                      labelText: 'Tipe Lokasi',
                      isDense: true,
                    ),
                    items: const [
                      DropdownMenuItem(value: null, child: Text('Semua Lokasi')),
                      DropdownMenuItem(value: 'dalam_kabupaten', child: Text('Dalam Kab.')),
                      DropdownMenuItem(value: 'luar_kabupaten', child: Text('Luar Kab.')),
                    ],
                    onChanged: (val) {
                      provider.setFilters(
                        status: provider.filterStatus,
                        tipeLokasi: val,
                      );
                    },
                  ),
                ),
              ],
            ),
          ),
          Expanded(
            child: RefreshIndicator(
              onRefresh: () => provider.loadAgendas(page: 1),
              child: Builder(
                builder: (context) {
                  if (provider.isLoading && provider.agendas.isEmpty) {
                    return const Center(child: CircularProgressIndicator());
                  }
                  if (provider.errorMessage != null && provider.agendas.isEmpty) {
                    return Center(
                      child: Padding(
                        padding: const EdgeInsets.all(24),
                        child: Text(
                          provider.errorMessage!,
                          style: const TextStyle(color: Colors.red),
                          textAlign: TextAlign.center,
                        ),
                      ),
                    );
                  }
                  if (provider.agendas.isEmpty) {
                    return const Center(
                      child: Text('Belum ada agenda untuk ditampilkan.'),
                    );
                  }

                  return ListView.builder(
                    key: const Key('agenda_list_view'),
                    padding: const EdgeInsets.all(16),
                    itemCount: provider.agendas.length + (provider.hasMorePages ? 1 : 0),
                    itemBuilder: (context, index) {
                      if (index >= provider.agendas.length) {
                        return Padding(
                          padding: const EdgeInsets.symmetric(vertical: 12),
                          child: Center(
                            child: OutlinedButton(
                              onPressed: provider.isLoading
                                  ? null
                                  : () => provider.loadAgendas(page: provider.currentPage + 1),
                              child: const Text('Muat Lebih Banyak'),
                            ),
                          ),
                        );
                      }

                      final agenda = provider.agendas[index];
                      return Card(
                        margin: const EdgeInsets.only(bottom: 12),
                        child: InkWell(
                          borderRadius: BorderRadius.circular(14),
                          onTap: () => _openDetail(agenda),
                          child: Padding(
                            padding: const EdgeInsets.all(14),
                            child: Column(
                              crossAxisAlignment: CrossAxisAlignment.start,
                              children: [
                                Row(
                                  crossAxisAlignment: CrossAxisAlignment.start,
                                  children: [
                                    Expanded(
                                      child: Text(
                                        agenda.judulAgenda,
                                        style: const TextStyle(
                                          fontWeight: FontWeight.bold,
                                          fontSize: 15,
                                        ),
                                      ),
                                    ),
                                    const SizedBox(width: 8),
                                    StatusBadge(
                                      label: agenda.labelStatus,
                                      statusKey: agenda.status,
                                    ),
                                  ],
                                ),
                                const SizedBox(height: 6),
                                Text(
                                  '${Formatters.dateRange(agenda.tanggalMulai, agenda.tanggalSelesai)} • ${agenda.durasiHari} Hari',
                                  style: TextStyle(fontSize: 12, color: Colors.grey.shade700),
                                ),
                                const SizedBox(height: 4),
                                Text(
                                  'Lokasi: ${agenda.lokasiDisplay}',
                                  style: TextStyle(fontSize: 12, color: Colors.grey.shade800),
                                ),
                                if (agenda.kegiatanNama != null) ...[
                                  const SizedBox(height: 2),
                                  Text(
                                    'Kegiatan: ${agenda.kegiatanNama}',
                                    style: TextStyle(fontSize: 12, color: Colors.grey.shade600),
                                  ),
                                ],
                              ],
                            ),
                          ),
                        ),
                      );
                    },
                  );
                },
              ),
            ),
          ),
        ],
      ),
      floatingActionButton: FloatingActionButton.extended(
        key: const Key('create_agenda_fab'),
        onPressed: _openCreateForm,
        icon: const Icon(Icons.add),
        label: const Text('Tambah Agenda'),
      ),
    );
  }
}
