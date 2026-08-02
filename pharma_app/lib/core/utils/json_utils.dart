class JsonUtils {
  JsonUtils._();

  static int asInt(dynamic value, {int fallback = 0}) {
    if (value is int) {
      return value;
    }

    if (value is num) {
      return value.toInt();
    }

    if (value is String) {
      return int.tryParse(value.trim()) ?? fallback;
    }

    return fallback;
  }

  static int? asNullableInt(dynamic value) {
    if (value == null) {
      return null;
    }

    if (value is int) {
      return value;
    }

    if (value is num) {
      return value.toInt();
    }

    if (value is String) {
      return int.tryParse(value.trim());
    }

    return null;
  }

  static String asString(dynamic value, {String fallback = ''}) {
    if (value is String) {
      return value;
    }

    if (value == null) {
      return fallback;
    }

    return value.toString();
  }

  static String? asNullableString(dynamic value) {
    final normalized = asString(value).trim();
    if (normalized.isEmpty) {
      return null;
    }

    return normalized;
  }

  static Map<String, dynamic> asMap(dynamic value) {
    if (value is Map<String, dynamic>) {
      return value;
    }

    if (value is Map) {
      return value.map(
        (key, item) => MapEntry(key.toString(), item),
      );
    }

    return const <String, dynamic>{};
  }

  static List<dynamic> asList(dynamic value) {
    if (value is List<dynamic>) {
      return value;
    }

    if (value is List) {
      return List<dynamic>.from(value);
    }

    return const <dynamic>[];
  }

  static List<String> asStringList(dynamic value) {
    return asList(value)
        .map((item) => asString(item).trim())
        .where((item) => item.isNotEmpty)
        .toList();
  }

  static DateTime? asDateTime(dynamic value) {
    final normalized = asNullableString(value);
    if (normalized == null) {
      return null;
    }

    return DateTime.tryParse(normalized);
  }
}
