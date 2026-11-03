import 'package:flutter/foundation.dart';
import '../../../core/network/api_exception.dart';
import '../models/agenda_model.dart';
import '../repositories/agenda_repository.dart';

class AgendaProvider extends ChangeNotifier {
  final AgendaRepository agendaRepository;

  List<AgendaModel> _agendas = [];
  AgendaModel? _selectedAgenda;
  bool _isLoading = false;
  String? _errorMessage;
  Map<String, List<String>>? _validationErrors;
  int _currentPage = 1;
  int _lastPage = 1;
  int _total = 0;

  String? _filterStatus;
  String? _filterTipeLokasi;

  AgendaProvider({required this.agendaRepository});

  List<AgendaModel> get agendas => _agendas;
  AgendaModel? get selectedAgenda => _selectedAgenda;
  bool get isLoading => _isLoading;
  String? get errorMessage => _errorMessage;
  Map<String, List<String>>? get validationErrors => _validationErrors;
  int get currentPage => _currentPage;
  int get lastPage => _lastPage;
  int get total => _total;
  String? get filterStatus => _filterStatus;
  String? get filterTipeLokasi => _filterTipeLokasi;
  bool get hasMorePages => _currentPage < _lastPage;

  void setFilters({String? status, String? tipeLokasi}) {
    _filterStatus = status;
    _filterTipeLokasi = tipeLokasi;
    loadAgendas(page: 1);
  }

  Future<void> loadAgendas({int page = 1}) async {
    _isLoading = true;
    _errorMessage = null;
    notifyListeners();

    try {
      final result = await agendaRepository.fetchAgendas(
        page: page,
        status: _filterStatus,
        tipeLokasi: _filterTipeLokasi,
      );
      if (page == 1) {
        _agendas = result.items;
      } else {
        _agendas = [..._agendas, ...result.items];
      }
      _currentPage = result.currentPage;
      _lastPage = result.lastPage;
      _total = result.total;
    } on ApiException catch (e) {
      _errorMessage = e.message;
    } catch (_) {
      _errorMessage = 'Gagal memuat daftar agenda.';
    } finally {
      _isLoading = false;
      notifyListeners();
    }
  }

  Future<AgendaModel?> loadAgendaDetail(int id) async {
    _isLoading = true;
    _errorMessage = null;
    notifyListeners();

    try {
      _selectedAgenda = await agendaRepository.fetchAgendaDetail(id);
      return _selectedAgenda;
    } on ApiException catch (e) {
      _errorMessage = e.message;
      return null;
    } finally {
      _isLoading = false;
      notifyListeners();
    }
  }

  Future<bool> saveAgenda({
    int? id,
    required Map<String, dynamic> payload,
  }) async {
    _isLoading = true;
    _errorMessage = null;
    _validationErrors = null;
    notifyListeners();

    try {
      if (id == null) {
        final created = await agendaRepository.createAgenda(payload);
        _agendas = [created, ..._agendas];
        _selectedAgenda = created;
      } else {
        final updated = await agendaRepository.updateAgenda(id, payload);
        _agendas = _agendas.map((a) => a.id == id ? updated : a).toList();
        _selectedAgenda = updated;
      }
      return true;
    } on ApiException catch (e) {
      _errorMessage = e.firstValidationMessage;
      _validationErrors = e.errors;
      return false;
    } catch (_) {
      _errorMessage = 'Gagal menyimpan agenda.';
      return false;
    } finally {
      _isLoading = false;
      notifyListeners();
    }
  }

  Future<bool> deleteAgenda(int id) async {
    _isLoading = true;
    _errorMessage = null;
    notifyListeners();

    try {
      await agendaRepository.deleteAgenda(id);
      _agendas = _agendas.where((a) => a.id != id).toList();
      if (_selectedAgenda?.id == id) {
        _selectedAgenda = null;
      }
      return true;
    } on ApiException catch (e) {
      _errorMessage = e.message;
      return false;
    } finally {
      _isLoading = false;
      notifyListeners();
    }
  }
}
