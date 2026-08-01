{{-- resources/views/auth/two-factor-setup.blade.php --}}
@extends('layouts.app')

@section('title', 'Setup Two-Factor Authentication')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="fas fa-shield-alt"></i> Two-Factor Authentication Setup</h5>
                </div>
                <div class="card-body">
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle"></i>
                        Enhance your account security by enabling two-factor authentication.
                        You'll need to verify your identity using a 6-digit code from your authenticator app.
                    </div>
                    
                    <div class="text-center mb-4">
                        <h6>Step 1: Scan the QR Code</h6>
                        <p class="text-muted">Scan this QR code with your authenticator app (Google Authenticator, Authy, etc.)</p>
                        <div class="qr-code-container p-3 bg-light d-inline-block rounded">
                            <img src="https://api.qrserver.com/v1/create-qr-code/?size=300x300&data={{ urlencode($qrCodeUrl) }}" 
                                 alt="QR Code" 
                                 class="img-fluid">
                        </div>
                        <div class="mt-3">
                            <p class="text-muted">Or enter this secret key manually:</p>
                            <code class="bg-light p-2 rounded d-inline-block">{{ $secret }}</code>
                            <button class="btn btn-sm btn-outline-secondary ms-2" onclick="copySecret()">
                                <i class="fas fa-copy"></i> Copy
                            </button>
                        </div>
                    </div>
                    
                    <div class="text-center mb-4">
                        <h6>Step 2: Verify Setup</h6>
                        <p class="text-muted">Enter the 6-digit code from your authenticator app to verify setup</p>
                        
                        <form method="POST" action="{{ route('2fa.enable') }}" id="setupForm">
                            @csrf
                            <input type="hidden" name="secret" value="{{ $secret }}">
                            <div class="row justify-content-center">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <input type="text" 
                                               name="code" 
                                               class="form-control form-control-lg text-center" 
                                               placeholder="000000"
                                               maxlength="6"
                                               required
                                               style="letter-spacing: 8px; font-size: 24px; font-weight: 600;">
                                    </div>
                                </div>
                            </div>
                            <button type="submit" class="btn btn-primary btn-lg mt-3">
                                <i class="fas fa-check-circle"></i> Enable 2FA
                            </button>
                        </form>
                    </div>
                    
                    <div class="alert alert-warning">
                        <i class="fas fa-exclamation-triangle"></i>
                        <strong>Important:</strong> Save your recovery codes in a safe place. You'll need them if you lose access to your authenticator app.
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function copySecret() {
        const secret = '{{ $secret }}';
        navigator.clipboard.writeText(secret).then(function() {
            alert('Secret key copied to clipboard!');
        }, function() {
            // Fallback
            const input = document.createElement('input');
            input.value = secret;
            document.body.appendChild(input);
            input.select();
            document.execCommand('copy');
            document.body.removeChild(input);
            alert('Secret key copied to clipboard!');
        });
    }
    
    document.getElementById('setupForm').addEventListener('submit', function(e) {
        const btn = this.querySelector('button[type="submit"]');
        btn.disabled = true;
        btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Enabling...';
    });
</script>
@endsection