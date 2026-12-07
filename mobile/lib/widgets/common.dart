import 'package:flutter/material.dart';

import '../core/app_icons.dart';
import '../core/theme.dart';
import 'glass.dart';

/// Small pieces used on several screens, kept here so the screens stay short.

class EmptyState extends StatelessWidget {
  const EmptyState({super.key, required this.icon, required this.title, this.message, this.action});

  final DuoIconData icon;
  final String title;
  final String? message;
  final Widget? action;

  @override
  Widget build(BuildContext context) {
    final ColorScheme c = Theme.of(context).colorScheme;
    return Center(
      child: Padding(
        padding: const EdgeInsets.all(32),
        child: Column(
          mainAxisSize: MainAxisSize.min,
          children: <Widget>[
            Container(
              width: 92,
              height: 92,
              decoration: BoxDecoration(
                shape: BoxShape.circle,
                color: c.primary.withOpacity(.08),
                border: Border.all(color: c.primary.withOpacity(.14)),
              ),
              alignment: Alignment.center,
              child: DuoIcon(icon, size: 46, gradient: true),
            ),
            const SizedBox(height: 16),
            Text(title, style: Theme.of(context).textTheme.titleLarge?.copyWith(fontSize: 19), textAlign: TextAlign.center),
            if (message != null) ...<Widget>[
              const SizedBox(height: 6),
              Text(message!, textAlign: TextAlign.center, style: TextStyle(color: c.onSurfaceVariant)),
            ],
            if (action != null) ...<Widget>[const SizedBox(height: 16), action!],
          ],
        ),
      ),
    );
  }
}

class SectionCard extends StatelessWidget {
  const SectionCard({super.key, required this.child, this.title, this.padding});

  final Widget child;
  final String? title;
  final EdgeInsets? padding;

  @override
  Widget build(BuildContext context) {
    return Card(
      child: Padding(
        padding: padding ?? const EdgeInsets.all(16),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: <Widget>[
            if (title != null) ...<Widget>[
              Text(title!, style: Theme.of(context).textTheme.titleLarge?.copyWith(fontSize: 17)),
              const SizedBox(height: 12),
            ],
            child,
          ],
        ),
      ),
    );
  }
}

class StatTile extends StatelessWidget {
  const StatTile({super.key, required this.label, required this.value, this.sub, this.icon, this.onTap});

  final String label;
  final String value;
  final String? sub;
  final DuoIconData? icon;
  final VoidCallback? onTap;

  @override
  Widget build(BuildContext context) {
    final ColorScheme c = Theme.of(context).colorScheme;
    return Card(
      child: InkWell(
        onTap: onTap,
        borderRadius: BorderRadius.circular(20),
        child: Padding(
          padding: const EdgeInsets.all(16),
          child: Column(
            crossAxisAlignment: CrossAxisAlignment.start,
            mainAxisSize: MainAxisSize.min,
            children: <Widget>[
              Row(
                children: <Widget>[
                  if (icon != null) ...<Widget>[IconTile(icon!, size: 32), const SizedBox(width: 10)],
                  Expanded(child: Text(label, style: TextStyle(fontSize: 12, color: c.onSurfaceVariant))),
                ],
              ),
              const SizedBox(height: 12),
              FittedBox(
                fit: BoxFit.scaleDown,
                alignment: Alignment.centerLeft,
                child: Text(value,
                    style: const TextStyle(
                      fontFamily: AppTheme.displayFont,
                      fontSize: 24,
                      fontWeight: FontWeight.w800,
                      letterSpacing: -.6,
                      fontFeatures: <FontFeature>[FontFeature.tabularFigures()],
                    )),
              ),
              if (sub != null) Text(sub!, style: TextStyle(fontSize: 11, color: c.onSurfaceVariant)),
            ],
          ),
        ),
      ),
    );
  }
}

/// A message that does not interrupt. Errors stay long enough to read.
void showMessage(BuildContext context, String message, {bool error = false}) {
  if (!context.mounted) return;
  ScaffoldMessenger.of(context)
    ..hideCurrentSnackBar()
    ..showSnackBar(SnackBar(
      content: Text(message),
      duration: Duration(seconds: error ? 6 : 3),
      backgroundColor: error ? Theme.of(context).colorScheme.error : null,
    ));
}

/// Asks before doing something that cannot be undone.
Future<bool> confirm(BuildContext context, String title, String message, {String yes = 'Confirm', bool danger = false}) async {
  final bool? ok = await showDialog<bool>(
    context: context,
    builder: (BuildContext context) => AlertDialog(
      title: Text(title),
      content: Text(message),
      actions: <Widget>[
        TextButton(onPressed: () => Navigator.pop(context, false), child: const Text('Cancel')),
        FilledButton(
          onPressed: () => Navigator.pop(context, true),
          style: danger ? FilledButton.styleFrom(backgroundColor: Theme.of(context).colorScheme.error) : null,
          child: Text(yes),
        ),
      ],
    ),
  );
  return ok ?? false;
}
