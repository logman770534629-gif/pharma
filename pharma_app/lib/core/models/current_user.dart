import 'package:pharma/core/utils/json_utils.dart';

class CurrentUser {
  final int id;
  final String name;
  final String email;
  final List<String> roles;
  final List<String> permissions;

  const CurrentUser({
    required this.id,
    required this.name,
    required this.email,
    required this.roles,
    required this.permissions,
  });

  factory CurrentUser.fromJson(Map<String, dynamic> json) {
    return CurrentUser(
      id: JsonUtils.asInt(json['id']),
      name: JsonUtils.asString(json['name']),
      email: JsonUtils.asString(json['email']),
      roles: JsonUtils.asStringList(json['roles']),
      permissions: JsonUtils.asStringList(json['permissions']),
    );
  }
}
