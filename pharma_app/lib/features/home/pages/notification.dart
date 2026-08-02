// import 'package:flutter/material.dart';

// class NotificationPage extends StatelessWidget {
//   const NotificationPage({super.key});

//   @override
//   Widget build(BuildContext context) {
//     return Center(
//       child: Text(
//         'هذه صفحة الإشعارات',
//         style: TextStyle(fontSize: 24, color: Colors.black),
//       ),
//     );
//   }
// }

import 'package:flutter/material.dart';

// 💡 1. نموذج البيانات لتمثيل كل إشعار
enum NotificationType { violation, license, payment, info }

class NotificationModel {
  final String id;
  final String title;
  final String body;
  final String timeAgo;
  final NotificationType type;
  bool isRead;

  NotificationModel({
    required this.id,
    required this.title,
    required this.body,
    required this.timeAgo,
    required this.type,
    this.isRead = false,
  });
}

// ----------------------------------------------

class NotificationPage extends StatefulWidget {
  const NotificationPage({super.key});

  @override
  State<NotificationPage> createState() => _NotificationPageState();
}

class _NotificationPageState extends State<NotificationPage> {
  // 💡 2. قائمة بيانات تجريبية لإظهار التصميم
  final List<NotificationModel> _notifications = [];

  @override
  void initState() {
    super.initState();
    _loadDummyData();
  }

  void _loadDummyData() {
    // بيانات تجريبية
    _notifications.addAll([
      NotificationModel(
        id: '1',
        title: 'مخالفة جديدة',
        body: 'تم تسجيل مخالفة "نقص أدوية" على صيدلية الشفاء.',
        timeAgo: 'منذ 5 دقائق',
        type: NotificationType.violation,
      ),
      NotificationModel(
        id: '2',
        title: 'انتهاء ترخيص قريب',
        body: 'ترخيص صيدلية السلام سينتهي خلال 30 يوم.',
        timeAgo: 'منذ 1 ساعة',
        type: NotificationType.license,
        isRead: false,
      ),
      NotificationModel(
        id: '3',
        title: 'تأخر في السداد',
        body: 'يرجى مراجعة متأخرات السداد لصيدلية الأمل.',
        timeAgo: 'منذ 3 ساعات',
        type: NotificationType.payment,
        isRead: true,
      ),
      NotificationModel(
        id: '4',
        title: 'تحديث للنظام',
        body: 'تم إضافة ميزات جديدة لتقارير المخالفات.',
        timeAgo: 'منذ 1 يوم',
        type: NotificationType.info,
        isRead: true,
      ),
      NotificationModel(
        id: '5',
        title: 'تم تجديد الترخيص',
        body: 'تم قبول طلب تجديد ترخيص صيدلية النور بنجاح.',
        timeAgo: 'منذ 2 يوم',
        type: NotificationType.license,
        isRead: true,
      ),
    ]);
    setState(() {});
  }

  // 💡 3. دالة لوضع علامة "مقروء" عند الضغط
  void _markAsRead(String id) {
    setState(() {
      final notification = _notifications.firstWhere((n) => n.id == id);
      notification.isRead = true;
    });
  }

  // 💡 4. دالة لوضع علامة "مقروء" للكل
  void _markAllAsRead() {
    setState(() {
      for (var notification in _notifications) {
        notification.isRead = true;
      }
    });
  }

  // 💡 5. ودجت لبناء الأيقونة بناءً على النوع
  Widget _buildIconForType(NotificationType type) {
    IconData icon;
    Color color;

    switch (type) {
      case NotificationType.violation:
        icon = Icons.error_outline; // أو Icons.report_problem
        color = Colors.red.shade700;
        break;
      case NotificationType.license:
        icon = Icons.badge_outlined; // أو Icons.assignment
        color = Colors.blue.shade700;
        break;
      case NotificationType.payment:
        icon = Icons.payment_outlined; // أو Icons.account_balance_wallet
        color = Colors.orange.shade800;
        break;
      case NotificationType.info:
      default:
        icon = Icons.info_outline;
        color = Colors.green.shade700;
        break;
    }

    return CircleAvatar(
      backgroundColor: color.withOpacity(0.1),
      child: Icon(icon, color: color, size: 28),
    );
  }

  @override
  Widget build(BuildContext context) {
    final unreadNotifications = _notifications.where((n) => !n.isRead).toList();
    final readNotifications = _notifications.where((n) => n.isRead).toList();

    // 💡 6. التحقق إذا كانت القائمة فارغة لإظهار "الحالة الفارغة"
    if (_notifications.isEmpty) {
      return _buildEmptyState();
    }

    return ListView(
      padding: const EdgeInsets.only(top: 8),
      children: [
        // 💡 7. زر "تمييز الكل كمقروء"
        if (unreadNotifications.isNotEmpty)
          Padding(
            padding: const EdgeInsets.symmetric(horizontal: 16.0, vertical: 4),
            child: Align(
              alignment: Alignment.centerLeft,
              child: TextButton(
                onPressed: _markAllAsRead,
                child: const Text('تمييز الكل كمقروء'),
              ),
            ),
          ),

        // 💡 8. قسم الإشعارات الجديدة
        if (unreadNotifications.isNotEmpty) ...[
          _buildSectionHeader('جديد'),
          ...unreadNotifications.map((n) => _buildNotificationTile(n)).toList(),
        ],

        // 💡 9. قسم الإشعارات المقروءة
        if (readNotifications.isNotEmpty) ...[
          _buildSectionHeader('مقروءة سابقاً'),
          ...readNotifications.map((n) => _buildNotificationTile(n)).toList(),
        ],
      ],
    );
  }

  // 💡 10. ودجت لعنوان كل قسم
  Widget _buildSectionHeader(String title) {
    return Padding(
      padding: const EdgeInsets.symmetric(horizontal: 16.0, vertical: 8.0),
      child: Text(
        title,
        style: TextStyle(
          fontWeight: FontWeight.bold,
          fontSize: 16,
          color: Colors.grey[700],
        ),
      ),
    );
  }

  // 💡 11. ودجت بناء كرت الإشعار
  Widget _buildNotificationTile(NotificationModel notification) {
    return Card(
      elevation: notification.isRead ? 0 : 2, // ظل خفيف لغير المقروء
      shadowColor: Colors.blue.withOpacity(0.2),
      margin: const EdgeInsets.symmetric(horizontal: 16, vertical: 6),
      shape: RoundedRectangleBorder(
        borderRadius: BorderRadius.circular(12),
        // حدود بسيطة للمقروء لتمييزه عن الخلفية
        side: BorderSide(
          color: notification.isRead
              ? Colors.grey.shade200
              : Colors.transparent,
          width: 1,
        ),
      ),
      child: ListTile(
        contentPadding: const EdgeInsets.symmetric(
          vertical: 10,
          horizontal: 16,
        ),
        leading: _buildIconForType(notification.type),
        title: Text(
          notification.title,
          style: const TextStyle(fontWeight: FontWeight.bold, fontSize: 16),
        ),
        subtitle: Text(
          "${notification.body}\n${notification.timeAgo}",
          style: TextStyle(
            color: Colors.grey.shade700,
            height: 1.4, // لزيادة التباعد بين السطور
          ),
        ),
        isThreeLine: true,
        onTap: () {
          if (!notification.isRead) {
            _markAsRead(notification.id);
          }
          // يمكنك هنا إضافة كود للانتقال لتفاصيل الإشعار
          // مثلاً: Navigator.push(...);
        },
      ),
    );
  }

  // 💡 12. ودجت "الحالة الفارغة" الاحترافية
  Widget _buildEmptyState() {
    return Center(
      child: Column(
        mainAxisAlignment: MainAxisAlignment.center,
        children: [
          Icon(
            Icons.notifications_off_outlined,
            size: 80,
            color: Colors.grey[400],
          ),
          const SizedBox(height: 16),
          const Text(
            'لا توجد إشعارات',
            style: TextStyle(fontSize: 20, fontWeight: FontWeight.bold),
          ),
          const SizedBox(height: 8),
          Text(
            'ستظهر إشعاراتك وتنبيهاتك هنا عند وصولها.',
            style: TextStyle(fontSize: 16, color: Colors.grey[600]),
            textAlign: TextAlign.center,
          ),
        ],
      ),
    );
  }
}
