import 'package:flutter/material.dart';

class PharmacyCard extends StatelessWidget {
  const PharmacyCard({
    super.key,
    this.isActive,
    required this.namepharmacy,
    required this.addresspharmacy,
    this.violationCount,
    this.onTap,
  });

  final String? isActive;
  final String? namepharmacy;
  final String? addresspharmacy;
  final int? violationCount;
  final VoidCallback? onTap;

  @override
  Widget build(BuildContext context) {
    final theme = Theme.of(context);
    final isDark = theme.brightness == Brightness.dark;
    final status = (isActive ?? '').trim();

    Color backgroundColor;
    Color textColor;
    switch (status) {
      case 'مرخص':
        backgroundColor = Colors.green.shade100;
        textColor = Colors.green.shade800;
        break;
      case 'قيد المعاملة':
        backgroundColor = Colors.yellow.shade100;
        textColor = Colors.orange.shade800;
        break;
      case 'جديد':
        backgroundColor = Colors.blue.shade100;
        textColor = Colors.blue.shade800;
        break;
      default:
        backgroundColor = Colors.grey.shade200;
        textColor = Colors.grey.shade800;
    }

    final cardGradient = isDark
        ? const [Color(0xFF162033), Color(0xFF1B2940)]
        : const [Color(0xFFF8FCFF), Color(0xFFF3F8FF)];
    final cardBorder = isDark
        ? const Color(0xFF24354D)
        : const Color(0xFFDCE8F4);
    final titleColor = isDark ? Colors.white : const Color(0xFF162033);
    final subtitleColor = isDark
        ? const Color(0xFFB7C4D6)
        : Colors.blueGrey.shade600;
    final arrowColor = isDark
        ? const Color(0xFF9CB0C9)
        : const Color(0xFF7A8AA0);
    final avatarBackground = isDark
        ? const Color(0xFF20314A)
        : const Color(0xFFE8F3FF);
    final violationsBackground = isDark
        ? const Color(0xFF3B2A18)
        : const Color(0xFFFFF3E8);
    final violationsForeground = isDark
        ? const Color(0xFFFFB56A)
        : const Color(0xFFC96C14);

    return Directionality(
      textDirection: TextDirection.rtl,
      child: Padding(
        padding: const EdgeInsets.symmetric(horizontal: 12, vertical: 8),
        child: Material(
          color: Colors.transparent,
          child: InkWell(
            onTap: onTap,
            borderRadius: BorderRadius.circular(22),
            child: Ink(
              decoration: BoxDecoration(
                borderRadius: BorderRadius.circular(22),
                gradient: LinearGradient(
                  colors: cardGradient,
                  begin: Alignment.topRight,
                  end: Alignment.bottomLeft,
                ),
                border: Border.all(color: cardBorder),
                boxShadow: [
                  BoxShadow(
                    color: isDark
                        ? const Color(0x22000000)
                        : const Color(0x120F172A),
                    blurRadius: 16,
                    offset: const Offset(0, 8),
                  ),
                ],
              ),
              child: Padding(
                padding: const EdgeInsets.all(16),
                child: Row(
                  children: [
                    Container(
                      width: 58,
                      height: 58,
                      decoration: BoxDecoration(
                        color: avatarBackground,
                        borderRadius: BorderRadius.circular(18),
                      ),
                      child: ClipRRect(
                        borderRadius: BorderRadius.circular(18),
                        child: Image.asset(
                          'assets/pharmacy2.png',
                          fit: BoxFit.cover,
                          errorBuilder: (context, error, stackTrace) {
                            return const Icon(
                              Icons.local_pharmacy_rounded,
                              color: Color(0xFF1E88E5),
                              size: 28,
                            );
                          },
                        ),
                      ),
                    ),
                    const SizedBox(width: 14),
                    Expanded(
                      child: Column(
                        crossAxisAlignment: CrossAxisAlignment.start,
                        children: [
                          Text(
                            namepharmacy ?? 'صيدلية غير معروفة',
                            style: TextStyle(
                              fontWeight: FontWeight.w800,
                              fontSize: 18,
                              color: titleColor,
                            ),
                          ),
                          const SizedBox(height: 6),
                          Text(
                            addresspharmacy ?? 'عنوان غير معروف',
                            maxLines: 2,
                            overflow: TextOverflow.ellipsis,
                            style: TextStyle(
                              color: subtitleColor,
                              fontSize: 14,
                              height: 1.35,
                            ),
                          ),
                          const SizedBox(height: 12),
                          Wrap(
                            spacing: 10,
                            runSpacing: 8,
                            children: [
                              Container(
                                padding: const EdgeInsets.symmetric(
                                  horizontal: 12,
                                  vertical: 7,
                                ),
                                decoration: BoxDecoration(
                                  color: backgroundColor,
                                  borderRadius: BorderRadius.circular(999),
                                  border: Border.all(
                                    color: textColor.withValues(alpha: 0.18),
                                  ),
                                ),
                                child: Text(
                                  status.isEmpty ? 'غير معروف' : status,
                                  style: TextStyle(
                                    color: textColor,
                                    fontWeight: FontWeight.w700,
                                    fontSize: 13,
                                  ),
                                ),
                              ),
                              if (violationCount != null) ...[
                                Container(
                                  padding: const EdgeInsets.symmetric(
                                    horizontal: 10,
                                    vertical: 7,
                                  ),
                                  decoration: BoxDecoration(
                                    color: violationsBackground,
                                    borderRadius: BorderRadius.circular(999),
                                  ),
                                  child: Text(
                                    '$violationCount مخالفات',
                                    style: TextStyle(
                                      color: violationsForeground,
                                      fontWeight: FontWeight.w700,
                                      fontSize: 12,
                                    ),
                                  ),
                                ),
                              ],
                            ],
                          ),
                        ],
                      ),
                    ),
                    const SizedBox(width: 8),
                    Icon(
                      Icons.arrow_forward_ios_rounded,
                      size: 18,
                      color: arrowColor,
                    ),
                  ],
                ),
              ),
            ),
          ),
        ),
      ),
    );
  }
}
