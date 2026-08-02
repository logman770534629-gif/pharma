import 'package:flutter/material.dart';
import 'package:pharma/features/home/widgets/pharmacy_card.dart';

// --- (اختياري ولكن يُفضل) أنشأنا كلاس لنمذجة البيانات ---
class Pharmacy {
  final String namepharmacy;
  final String addresspharmacy;
  final String isActive; // 'مرخص', 'قيد المعاملة', 'جديد'

  const Pharmacy({
    required this.namepharmacy,
    required this.addresspharmacy,
    required this.isActive,
  });
}

class Tarakees extends StatefulWidget {
  const Tarakees({super.key});

  @override
  State<Tarakees> createState() => _TarakeesState();
}

class _TarakeesState extends State<Tarakees> {
  // 1. قائمة الفلاتر
  final List<String> labels = const [
    'الكل',
    'المرخصة',
    'قيد المعاملة',
    'جديدة',
  ];

  String selectedLabel = 'الكل';

  final List<Pharmacy> allPharmacies = const [
    Pharmacy(
      isActive: 'مرخص',
      namepharmacy: 'صيدلية الشفاء',
      addresspharmacy: 'شارع النور، المدينة',
    ),
    Pharmacy(
      isActive: 'قيد المعاملة',
      namepharmacy: 'صيدلية السلام',
      addresspharmacy: 'شارع السلام، المدينة',
    ),
    Pharmacy(
      isActive: 'جديد',
      namepharmacy: 'صيدلية الأمل',
      addresspharmacy: 'شارع الأمل، المدينة',
    ),
    Pharmacy(
      isActive: 'مرخص',
      namepharmacy: 'صيدلية الشفاء (فرع 2)',
      addresspharmacy: 'شارع النور، المدينة',
    ),
    Pharmacy(
      isActive: 'قيد المعاملة',
      namepharmacy: 'صيدلية السلام (فرع 2)',
      addresspharmacy: 'شارع السلام، المدينة',
    ),
    Pharmacy(
      isActive: 'جديد',
      namepharmacy: 'صيدلية الأمل (فرع 2)',
      addresspharmacy: 'شارع الأمل، المدينة',
    ),
  ];

  List<Pharmacy> filteredPharmacies = [];

  @override
  void initState() {
    super.initState();
    filteredPharmacies = allPharmacies;
  }

  // 6. دالة الفلترة
  void _filterPharmacies() {
    setState(() {
      if (selectedLabel == 'الكل') {
        filteredPharmacies = allPharmacies;
      } else if (selectedLabel == 'المرخصة') {
        // لاحظ: الفلتر 'المرخصة' يطابق البيانات 'مرخص'
        filteredPharmacies = allPharmacies
            .where((p) => p.isActive == 'مرخص')
            .toList();
      } else if (selectedLabel == 'قيد المعاملة') {
        filteredPharmacies = allPharmacies
            .where((p) => p.isActive == 'قيد المعاملة')
            .toList();
      } else if (selectedLabel == 'جديدة') {
        // لاحظ: الفلتر 'جديدة' يطابق البيانات 'جديد'
        filteredPharmacies = allPharmacies
            .where((p) => p.isActive == 'جديد')
            .toList();
      }
    });
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      body: Column(
        children: [
          // --- شريط الفلاتر التفاعلي ---
          SingleChildScrollView(
            scrollDirection: Axis.horizontal,
            child: Row(
              children: labels.map((label) {
                final bool isSelected = selectedLabel == label;
                return Padding(
                  padding: const EdgeInsets.symmetric(
                    horizontal: 8.0,
                    vertical: 12.0,
                  ),
                  // 7. استخدام ChoiceChip للتفاعل
                  child: ChoiceChip(
                    label: Text(
                      label,
                      style: TextStyle(
                        fontWeight: FontWeight.bold,
                        fontSize: 16,
                        color: isSelected ? Colors.white : Colors.black87,
                      ),
                    ),
                    selected: isSelected,
                    // لون الشريحة عند اختيارها
                    selectedColor: Theme.of(context).primaryColor,
                    // لونها العادي
                    backgroundColor: Colors.grey[200],
                    // إزالة علامة الاختيار الافتراضية إذا أردت
                    showCheckmark: false,
                    onSelected: (bool selected) {
                      if (selected) {
                        // 8. تحديث الحالة واستدعاء دالة الفلترة
                        setState(() {
                          selectedLabel = label;
                          _filterPharmacies();
                        });
                      }
                    },
                  ),
                );
              }).toList(),
            ),
          ),

          // --- القائمة المُفلترة ---
          Expanded(
            // 9. استخدام ListView.builder لعرض القائمة الديناميكية
            child: ListView.builder(
              itemCount: filteredPharmacies.length,
              itemBuilder: (context, index) {
                final pharmacy = filteredPharmacies[index];
                return PharmacyCard(
                  isActive: pharmacy.isActive,
                  namepharmacy: pharmacy.namepharmacy,
                  addresspharmacy: pharmacy.addresspharmacy,
                );
              },
            ),
          ),
        ],
      ),
    );
  }
}
