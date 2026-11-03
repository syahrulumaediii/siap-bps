import 'package:intl/intl.dart';

class Formatters {
  static final NumberFormat _rupiahFormatter = NumberFormat.currency(
    locale: 'id_ID',
    symbol: 'Rp ',
    decimalDigits: 0,
  );

  static String rupiah(num? value) {
    if (value == null) return 'Rp 0';
    return _rupiahFormatter.format(value);
  }

  static String dateIndo(String? isoDate) {
    if (isoDate == null || isoDate.isEmpty) return '-';
    final parsed = DateTime.tryParse(isoDate);
    if (parsed == null) return isoDate;
    const bulanNama = [
      '',
      'Jan',
      'Feb',
      'Mar',
      'Apr',
      'Mei',
      'Jun',
      'Jul',
      'Agu',
      'Sep',
      'Okt',
      'Nov',
      'Des',
    ];
    return '${parsed.day} ${bulanNama[parsed.month]} ${parsed.year}';
  }

  static String dateRange(String? start, String? end) {
    if (start == null || start.isEmpty) return '-';
    if (end == null || end.isEmpty || start == end) {
      return dateIndo(start);
    }
    return '${dateIndo(start)} s.d. ${dateIndo(end)}';
  }
}
