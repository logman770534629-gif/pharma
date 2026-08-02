import 'package:pharma/core/utils/json_utils.dart';

class DistrictOption {
  final int id;
  final String name;

  const DistrictOption({
    required this.id,
    required this.name,
  });

  factory DistrictOption.fromJson(Map<String, dynamic> json) {
    return DistrictOption(
      id: JsonUtils.asInt(json['id']),
      name: JsonUtils.asString(json['name']),
    );
  }
}
