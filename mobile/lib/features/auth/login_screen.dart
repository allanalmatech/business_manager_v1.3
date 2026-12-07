import 'dart:io';

import 'package:flutter/material.dart';

import '../../app.dart';
import '../../core/app_icons.dart';
import '../../core/result.dart';
import '../../core/theme.dart';
import '../../domain/models/catalog.dart';
import '../../widgets/common.dart';
import '../../widgets/glass.dart';

class LoginScreen extends StatefulWidget {
  const LoginScreen({super.key, required this.onSignedIn});

  final VoidCallback onSignedIn;

  @override
  State<LoginScreen> createState() => _LoginScreenState();
}

class _LoginScreenState extends State<LoginScreen> {
  final TextEditingController _user = TextEditingController();
  final TextEditingController _pass = TextEditingController();
  final GlobalKey<FormState> _form = GlobalKey<FormState>();
  bool _busy = false;
  bool _showPassword = false;
  String? _error;

  @override
  void dispose() {
    _user.dispose();
    _pass.dispose();
    super.dispose();
  }

  Future<void> _submit() async {
    if (!(_form.currentState?.validate() ?? false)) return;
    setState(() {
      _busy = true;
      _error = null;
    });

    final AppServices s = AppScope.of(context);
    final Result<Session> res = await s.auth.signIn(_user.text.trim(), _pass.text, _deviceName());
    if (!mounted) return;

    if (res is Err<Session>) {
      setState(() {
        _busy = false;
        _error = res.offline
            ? 'Cannot reach the shop server. Check the phone is online, then try again.'
            : res.message;
      });
      return;
    }
    widget.onSignedIn();
  }

  String _deviceName() {
    try {
      return Platform.isAndroid ? 'Android phone' : (Platform.isIOS ? 'iPhone' : 'Phone');
    } catch (_) {
      return 'Phone';
    }
  }

  @override
  Widget build(BuildContext context) {
    final ColorScheme c = Theme.of(context).colorScheme;
    return Scaffold(
      body: SafeArea(
        child: Center(
          child: SingleChildScrollView(
            padding: const EdgeInsets.all(24),
            child: ConstrainedBox(
              constraints: const BoxConstraints(maxWidth: 420),
              child: Form(
                key: _form,
                child: Column(
                  mainAxisSize: MainAxisSize.min,
                  crossAxisAlignment: CrossAxisAlignment.stretch,
                  children: <Widget>[
                    Align(
                      alignment: Alignment.centerLeft,
                      child: Container(
                        width: 64,
                        height: 64,
                        decoration: BoxDecoration(
                          gradient: AppGradients.of(context),
                          borderRadius: BorderRadius.circular(20),
                          border: Border.all(color: Colors.white.withOpacity(.18)),
                          boxShadow: <BoxShadow>[
                            BoxShadow(color: c.primary.withOpacity(.4), blurRadius: 24, offset: const Offset(0, 12), spreadRadius: -8),
                          ],
                        ),
                        child: DuoIcon(AppIcons.storefront, color: c.onPrimary, size: 34),
                      ),
                    ),
                    const SizedBox(height: 20),
                    Text('Business Manager', style: Theme.of(context).textTheme.headlineMedium),
                    const SizedBox(height: 4),
                    Text('Sign in to start selling', style: TextStyle(color: c.onSurfaceVariant)),
                    const SizedBox(height: 28),
                    TextFormField(
                      controller: _user,
                      autofillHints: const <String>[AutofillHints.username],
                      textInputAction: TextInputAction.next,
                      decoration: const InputDecoration(labelText: 'Username', prefixIcon: DuoIcon(AppIcons.person)),
                      validator: (String? v) => (v == null || v.trim().isEmpty) ? 'Enter your username' : null,
                    ),
                    const SizedBox(height: 12),
                    TextFormField(
                      controller: _pass,
                      obscureText: !_showPassword,
                      autofillHints: const <String>[AutofillHints.password],
                      textInputAction: TextInputAction.done,
                      onFieldSubmitted: (_) => _busy ? null : _submit(),
                      decoration: InputDecoration(
                        labelText: 'Password',
                        prefixIcon: const DuoIcon(AppIcons.lock),
                        suffixIcon: IconButton(
                          onPressed: () => setState(() => _showPassword = !_showPassword),
                          icon: DuoIcon(_showPassword ? AppIcons.visibilityOff : AppIcons.visibility),
                          tooltip: _showPassword ? 'Hide password' : 'Show password',
                        ),
                      ),
                      validator: (String? v) => (v == null || v.isEmpty) ? 'Enter your password' : null,
                    ),
                    if (_error != null) ...<Widget>[
                      const SizedBox(height: 16),
                      Container(
                        padding: const EdgeInsets.all(12),
                        decoration: BoxDecoration(
                          color: c.errorContainer,
                          borderRadius: BorderRadius.circular(12),
                        ),
                        child: Row(
                          children: <Widget>[
                            DuoIcon(AppIcons.error, color: c.onErrorContainer, size: 20),
                            const SizedBox(width: 10),
                            Expanded(child: Text(_error!, style: TextStyle(color: c.onErrorContainer))),
                          ],
                        ),
                      ),
                    ],
                    const SizedBox(height: 20),
                    GradientButton(
                      onPressed: _busy ? null : _submit,
                      label: _busy
                          ? const SizedBox(width: 22, height: 22, child: CircularProgressIndicator(strokeWidth: 2))
                          : const Text('Sign in'),
                    ),
                    const SizedBox(height: 16),
                    Text(
                      'Sign in once while you have a connection. After that the app keeps working without one.',
                      textAlign: TextAlign.center,
                      style: TextStyle(fontSize: 12, color: c.onSurfaceVariant),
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
