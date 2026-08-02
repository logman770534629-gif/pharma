import 'package:pharma/core/models/current_user.dart';

class LoginResult {
  final String token;
  final CurrentUser user;

  const LoginResult({
    required this.token,
    required this.user,
  });
}
