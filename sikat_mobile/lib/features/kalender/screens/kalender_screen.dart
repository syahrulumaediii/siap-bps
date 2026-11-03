import 'package:flutter/material.dart';
import 'package:provider/provider.dart';
import '../../../core/theme/app_theme.dart';
import '../../../core/utils/formatters.dart';
import '../../dashboard/repositories/sikat_data_repository.dart';

class KalenderScreen extends StatefulWidget {
  const KalenderScreen({super.key});

  @override
  State<KalenderScreen> createState() => _KalenderScreenState();
}

class _KalenderScreenState extends State<KalenderScreen> {
  DateTime _selectedMonth = DateTime(DateTime.now().year, DateTime.now().month, 1);
  Future<List<Map<String, dynamic>>>? _future;

  @override
  void initState() {
    super.initState();
    _loadEvents();
  }

  void _loadEvents() {
    final start = DateTime(_selectedMonth.year, _selectedMonth.month, 1);
    final end = DateTime(_selectedMonth.year, _selectedMonth.month + 1, 0);
    final startStr = start.toIso8601String().split('T').first;
    final endStr = end.toIso8601String().split('T').first;

    setState(() {
      _future = context.read<SikatDataRepository>().fetchKalenderEvents(
            start: startStr,
            end: endStr,
          );
    });
  }

  void _changeMonth(int delta) {
    setState(() {
      _selectedMonth = DateTime(_selectedMonth.year, _selectedMonth.month + delta, 1);
    });
    _loadEvents();
  }

  @override
  Widget build(BuildContext context) {
    final monthLabel = Formatters.dateIndo(_selectedMonth.toIso8601String());

    return Column(
      children: [
        Container(
          color: Colors.white,
          padding: const EdgeInsets.symmetric(horizontal: 16, vertical: 10),
          child: Row(
            mainAxisAlignment: MainAxisAlignment.spaceBetween,
            children: [
              IconButton(
                onPressed: () => _changeMonth(-1),
                icon: const Icon(Icons.chevron_left),
              ),
              Text(
                'Periode Kalender: $monthLabel',
                style: const TextStyle(fontWeight: FontWeight.bold, fontSize: 15),
              ),
              IconButton(
                onPressed: () => _changeMonth(1),
                icon: const Icon(Icons.chevron_right),
              ),
            ],
          ),
        ),
        Expanded(
          child: FutureBuilder<List<Map<String, dynamic>>>(
            future: _future,
            builder: (context, snapshot) {
              if (snapshot.connectionState == ConnectionState.waiting) {
                return const Center(child: CircularProgressIndicator());
              }
              if (snapshot.hasError) {
                return Center(
                  child: Text('Gagal memuat kalender: ${snapshot.error}'),
                );
              }
              final events = snapshot.data ?? [];
              if (events.isEmpty) {
                return const Center(
                  child: Text('Tidak ada jadwal agenda atau cuti pada bulan ini.'),
                );
              }
              return ListView.builder(
                padding: const EdgeInsets.all(16),
                itemCount: events.length,
                itemBuilder: (context, index) {
                  final ev = events[index];
                  final props = (ev['extendedProps'] as Map<String, dynamic>?) ?? {};
                  final isCuti = props['type'] == 'cuti';

                  return Card(
                    margin: const EdgeInsets.only(bottom: 10),
                    child: ListTile(
                      leading: CircleAvatar(
                        backgroundColor: isCuti
                            ? AppTheme.accentOrange.withValues(alpha: 0.16)
                            : AppTheme.primaryBlue.withValues(alpha: 0.16),
                        foregroundColor: isCuti ? AppTheme.accentOrange : AppTheme.primaryBlue,
                        child: Icon(isCuti ? Icons.beach_access : Icons.event_note),
                      ),
                      title: Text(
                        ev['title']?.toString() ?? '-',
                        style: const TextStyle(fontWeight: FontWeight.w600),
                      ),
                      subtitle: Text(
                        '${ev['start'] ?? '-'} • ${isCuti ? (props['jenis_cuti'] ?? 'Cuti') : (props['lokasi'] ?? '-')}',
                      ),
                    ),
                  );
                },
              );
            },
          ),
        ),
      ],
    );
  }
}
