import 'package:flutter/cupertino.dart';
import 'package:flutter/material.dart';

/// One place for colour, type and shape: the same glass look as the web app
/// (its "Classic Blue" and "Dark Midnight" themes).
///
/// The glass is drawn, not blurred: translucent fills, a lit top edge and a
/// soft light painted once behind each page. Real backdrop blur costs a frame
/// on low-end phones, and a till must never stutter.
class AppColors {
  AppColors._();

  // Light
  static const Color ground = Color(0xFFE9EEF6);
  static const Color ink = Color(0xFF0F1A2E);
  static const Color muted = Color(0xFF56627A);
  static const Color primary = Color(0xFF1F5FD0);
  static const Color primary2 = Color(0xFF0B6FA4);
  static const Color glow = Color(0xFFFFB48A);
  static const Color line = Color(0x170F1A2E);

  // Dark
  static const Color groundDark = Color(0xFF0B111B);
  static const Color surfaceDark = Color(0xFF18202D);
  static const Color inkDark = Color(0xFFE8EEF8);
  static const Color mutedDark = Color(0xFFA3B0C4);
  static const Color primaryDark = Color(0xFF7AA7FF);
  static const Color primary2Dark = Color(0xFF57D0F0);
  static const Color glowDark = Color(0xFF1D4A6E);
  static const Color lineDark = Color(0x14FFFFFF);

  static const Color success = Color(0xFF13784A);
  static const Color successDark = Color(0xFF5FD39A);
}

/// The accent gradient used on primary actions, the active tab and icon tiles.
class AppGradients {
  AppGradients._();

  static LinearGradient accent(Brightness b) => LinearGradient(
        begin: Alignment.topLeft,
        end: Alignment.bottomRight,
        colors: b == Brightness.dark
            ? const <Color>[AppColors.primaryDark, AppColors.primary2Dark]
            : const <Color>[AppColors.primary, AppColors.primary2],
      );

  static LinearGradient of(BuildContext context) => accent(Theme.of(context).brightness);
}

/// Glass fills for cards and bars, by brightness.
class Glass {
  Glass._();

  static Color fill(Brightness b) => b == Brightness.dark ? const Color(0xA8182030) : const Color(0xB8FFFFFF);
  static Color strong(Brightness b) => b == Brightness.dark ? const Color(0xE61C2738) : const Color(0xE6FFFFFF);
  static Color edge(Brightness b) => b == Brightness.dark ? const Color(0x14FFFFFF) : const Color(0xCCFFFFFF);
  static Color line(Brightness b) => b == Brightness.dark ? AppColors.lineDark : AppColors.line;
}

class AppTheme {
  static const String bodyFont = 'Onest';
  static const String displayFont = 'BricolageGrotesque';

  static ThemeData light() => _build(Brightness.light);
  static ThemeData dark() => _build(Brightness.dark);

  static ThemeData _build(Brightness brightness) {
    final bool isDark = brightness == Brightness.dark;
    final ColorScheme scheme = ColorScheme.fromSeed(
      seedColor: AppColors.primary,
      brightness: brightness,
    ).copyWith(
      primary: isDark ? AppColors.primaryDark : AppColors.primary,
      onPrimary: isDark ? const Color(0xFF071226) : Colors.white,
      secondary: isDark ? AppColors.primary2Dark : AppColors.primary2,
      surface: isDark ? AppColors.surfaceDark : Colors.white,
      onSurface: isDark ? AppColors.inkDark : AppColors.ink,
      onSurfaceVariant: isDark ? AppColors.mutedDark : AppColors.muted,
      outlineVariant: isDark ? AppColors.lineDark : AppColors.line,
    );

    final Color ink = scheme.onSurface;
    final Color edge = Glass.edge(brightness);
    final Color line = Glass.line(brightness);
    final Color fill = Glass.fill(brightness);
    final Color strong = Glass.strong(brightness);
    final BorderRadius r12 = BorderRadius.circular(14);

    final TextTheme base = (isDark ? ThemeData.dark() : ThemeData.light()).textTheme.apply(
          fontFamily: bodyFont,
          bodyColor: ink,
          displayColor: ink,
        );
    TextStyle? display(TextStyle? s, FontWeight w, double tracking) =>
        s?.copyWith(fontFamily: displayFont, fontWeight: w, letterSpacing: tracking, color: ink);
    final TextTheme text = base.copyWith(
      displayLarge: display(base.displayLarge, FontWeight.w800, -1.2),
      displayMedium: display(base.displayMedium, FontWeight.w800, -1),
      displaySmall: display(base.displaySmall, FontWeight.w800, -.8),
      headlineLarge: display(base.headlineLarge, FontWeight.w800, -.8),
      headlineMedium: display(base.headlineMedium, FontWeight.w700, -.6),
      headlineSmall: display(base.headlineSmall, FontWeight.w700, -.5),
      titleLarge: display(base.titleLarge, FontWeight.w700, -.4),
      titleMedium: base.titleMedium?.copyWith(fontWeight: FontWeight.w600, letterSpacing: -.1),
      titleSmall: base.titleSmall?.copyWith(fontWeight: FontWeight.w600),
      labelLarge: base.labelLarge?.copyWith(fontWeight: FontWeight.w600, letterSpacing: 0),
    );

    final OutlineInputBorder inputBorder = OutlineInputBorder(
      borderRadius: r12,
      borderSide: BorderSide(color: isDark ? const Color(0xFF6B7C98) : const Color(0xFF8592A8)),
    );

    return ThemeData(
      useMaterial3: true,
      brightness: brightness,
      colorScheme: scheme,
      fontFamily: bodyFont,
      textTheme: text,
      // Pages paint their own ground (see AppGround); the scaffold stays clear so it shows.
      scaffoldBackgroundColor: Colors.transparent,
      canvasColor: isDark ? AppColors.groundDark : AppColors.ground,
      visualDensity: VisualDensity.standard,
      pageTransitionsTheme: const PageTransitionsTheme(
        builders: <TargetPlatform, PageTransitionsBuilder>{
          TargetPlatform.android: GroundPageTransitionsBuilder(ZoomPageTransitionsBuilder()),
          TargetPlatform.iOS: GroundPageTransitionsBuilder(CupertinoPageTransitionsBuilder()),
          TargetPlatform.linux: GroundPageTransitionsBuilder(ZoomPageTransitionsBuilder()),
          TargetPlatform.macOS: GroundPageTransitionsBuilder(CupertinoPageTransitionsBuilder()),
          TargetPlatform.windows: GroundPageTransitionsBuilder(ZoomPageTransitionsBuilder()),
        },
      ),
      appBarTheme: AppBarTheme(
        backgroundColor: Colors.transparent,
        surfaceTintColor: Colors.transparent,
        foregroundColor: ink,
        elevation: 0,
        scrolledUnderElevation: 0,
        centerTitle: false,
        titleSpacing: 20,
        titleTextStyle: TextStyle(
          fontFamily: displayFont,
          fontSize: 24,
          fontWeight: FontWeight.w700,
          letterSpacing: -.6,
          color: ink,
        ),
      ),
      cardTheme: CardThemeData(
        elevation: 0,
        margin: EdgeInsets.zero,
        color: fill,
        surfaceTintColor: Colors.transparent,
        shadowColor: Colors.transparent,
        clipBehavior: Clip.antiAlias,
        shape: RoundedRectangleBorder(
          borderRadius: BorderRadius.circular(20),
          side: BorderSide(color: edge),
        ),
      ),
      dividerTheme: DividerThemeData(color: line, space: 1, thickness: 1),
      inputDecorationTheme: InputDecorationTheme(
        filled: true,
        fillColor: strong,
        border: inputBorder,
        enabledBorder: inputBorder,
        focusedBorder: inputBorder.copyWith(borderSide: BorderSide(color: scheme.primary, width: 2)),
        errorBorder: inputBorder.copyWith(borderSide: BorderSide(color: scheme.error)),
        focusedErrorBorder: inputBorder.copyWith(borderSide: BorderSide(color: scheme.error, width: 2)),
        contentPadding: const EdgeInsets.symmetric(horizontal: 16, vertical: 16),
        prefixIconColor: scheme.primary,
        hintStyle: TextStyle(color: scheme.onSurfaceVariant),
      ),
      filledButtonTheme: FilledButtonThemeData(
        style: FilledButton.styleFrom(
          minimumSize: const Size(0, 54), // comfortable with a thumb
          shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(16)),
          textStyle: const TextStyle(fontFamily: bodyFont, fontSize: 16, fontWeight: FontWeight.w600),
          elevation: 0,
        ),
      ),
      outlinedButtonTheme: OutlinedButtonThemeData(
        style: OutlinedButton.styleFrom(
          minimumSize: const Size(0, 48),
          backgroundColor: strong,
          side: BorderSide(color: line),
          foregroundColor: ink,
          shape: RoundedRectangleBorder(borderRadius: r12),
          textStyle: const TextStyle(fontFamily: bodyFont, fontWeight: FontWeight.w600),
        ),
      ),
      textButtonTheme: TextButtonThemeData(
        style: TextButton.styleFrom(
          shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(12)),
          textStyle: const TextStyle(fontFamily: bodyFont, fontWeight: FontWeight.w600),
        ),
      ),
      iconButtonTheme: IconButtonThemeData(
        style: IconButton.styleFrom(shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(12))),
      ),
      chipTheme: ChipThemeData(
        backgroundColor: strong,
        selectedColor: scheme.primary.withOpacity(isDark ? .28 : .14),
        side: BorderSide(color: line),
        shape: const StadiumBorder(),
        labelStyle: TextStyle(fontFamily: bodyFont, fontWeight: FontWeight.w600, color: ink),
      ),
      segmentedButtonTheme: SegmentedButtonThemeData(
        style: SegmentedButton.styleFrom(
          backgroundColor: strong,
          selectedBackgroundColor: scheme.primary.withOpacity(isDark ? .28 : .14),
          side: BorderSide(color: line),
          shape: RoundedRectangleBorder(borderRadius: r12),
        ),
      ),
      navigationBarTheme: NavigationBarThemeData(
        height: 70,
        elevation: 0,
        backgroundColor: strong,
        surfaceTintColor: Colors.transparent,
        indicatorColor: scheme.primary.withOpacity(isDark ? .24 : .13),
        indicatorShape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(14)),
        labelBehavior: NavigationDestinationLabelBehavior.alwaysShow,
        labelTextStyle: WidgetStateProperty.resolveWith((Set<WidgetState> s) => TextStyle(
              fontFamily: bodyFont,
              fontSize: 12,
              fontWeight: s.contains(WidgetState.selected) ? FontWeight.w700 : FontWeight.w500,
              color: s.contains(WidgetState.selected) ? ink : scheme.onSurfaceVariant,
            )),
      ),
      listTileTheme: ListTileThemeData(
        minVerticalPadding: 10,
        iconColor: scheme.primary,
        titleTextStyle: TextStyle(fontFamily: bodyFont, fontSize: 15, fontWeight: FontWeight.w600, color: ink),
        subtitleTextStyle: TextStyle(fontFamily: bodyFont, fontSize: 13, color: scheme.onSurfaceVariant),
        shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(14)),
      ),
      bottomSheetTheme: BottomSheetThemeData(
        backgroundColor: isDark ? AppColors.surfaceDark : Colors.white,
        surfaceTintColor: Colors.transparent,
        showDragHandle: true,
        shape: const RoundedRectangleBorder(borderRadius: BorderRadius.vertical(top: Radius.circular(26))),
      ),
      popupMenuTheme: PopupMenuThemeData(
        color: isDark ? AppColors.surfaceDark : Colors.white,
        surfaceTintColor: Colors.transparent,
        shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(16)),
      ),
      progressIndicatorTheme: ProgressIndicatorThemeData(color: scheme.primary),
      snackBarTheme: SnackBarThemeData(
        behavior: SnackBarBehavior.floating,
        backgroundColor: isDark ? const Color(0xFF243146) : AppColors.ink,
        contentTextStyle: const TextStyle(fontFamily: bodyFont, color: Colors.white, fontWeight: FontWeight.w500),
        shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(14)),
      ),
    );
  }
}

/// Paints the page ground (soft light behind the glass) under every route.
/// Built into the page transition so each page is opaque on its own and pages
/// never show through one another while they slide.
class GroundPageTransitionsBuilder extends PageTransitionsBuilder {
  const GroundPageTransitionsBuilder(this.inner);

  final PageTransitionsBuilder inner;

  @override
  Widget buildTransitions<T>(
    PageRoute<T> route,
    BuildContext context,
    Animation<double> animation,
    Animation<double> secondaryAnimation,
    Widget child,
  ) {
    return inner.buildTransitions<T>(route, context, animation, secondaryAnimation, AppGround(child: child));
  }
}

class AppGround extends StatelessWidget {
  const AppGround({super.key, required this.child});

  final Widget child;

  @override
  Widget build(BuildContext context) {
    final Brightness b = Theme.of(context).brightness;
    return CustomPaint(
      painter: _GroundPainter(b),
      isComplex: true,
      willChange: false,
      child: child,
    );
  }
}

class _GroundPainter extends CustomPainter {
  _GroundPainter(this.brightness);

  final Brightness brightness;

  @override
  void paint(Canvas canvas, Size size) {
    final bool dark = brightness == Brightness.dark;
    final Rect rect = Offset.zero & size;
    canvas.drawRect(rect, Paint()..color = dark ? AppColors.groundDark : AppColors.ground);

    void glow(Offset centre, double radius, Color colour, double strength) {
      final Paint p = Paint()
        ..shader = RadialGradient(
          colors: <Color>[colour.withOpacity(strength), colour.withOpacity(0)],
        ).createShader(Rect.fromCircle(center: centre, radius: radius));
      canvas.drawRect(rect, p);
    }

    final double w = size.width;
    final double h = size.height;
    glow(Offset(0, 0), w * 1.1, dark ? AppColors.primaryDark : AppColors.primary, dark ? .16 : .22);
    glow(Offset(w, h * .32), w * .95, dark ? AppColors.glowDark : AppColors.glow, dark ? .55 : .42);
    glow(Offset(w * .7, h * 1.05), w * 1.0, dark ? AppColors.primary2Dark : AppColors.primary2, dark ? .10 : .16);
  }

  @override
  bool shouldRepaint(_GroundPainter old) => old.brightness != brightness;
}
