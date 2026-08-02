import 'package:flutter/foundation.dart';
import 'package:pharma/core/models/current_user.dart';

class AppSession extends ChangeNotifier {
  AppSession._();

  static final AppSession instance = AppSession._();

  String? _token;
  CurrentUser? _user;

  String? get token => _token;
  CurrentUser? get user => _user;
  bool get isAuthenticated => _token != null && _user != null;

  void startSession({
    required String token,
    required CurrentUser user,
  }) {
    _token = token;
    _user = user;
    notifyListeners();
  }

  void clear() {
    _token = null;
    _user = null;
    notifyListeners();
  }
}
