@extends('layouts.app')

@section('title', 'Admin Settings')

@section('content')
<div class="settings-container">
    <div class="page-header">
        <div class="container-fluid">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <div class="header-content">
                        <div class="header-icon"><i class="fas fa-cogs"></i></div>
                        <div>
                            <h1 class="header-title">System Settings</h1>
                            <p class="header-subtitle">Configure application fees, payments, and system preferences</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="container-fluid">
        <form action="{{ route('admin.settings.update') }}" method="POST">
            @csrf
            
            <div class="row">
                <div class="col-lg-8">
                    <!-- Payment Settings -->
                    <div class="card mb-4">
                        <div class="card-header">
                            <i class="fas fa-credit-card"></i>
                            <h5>Payment Settings</h5>
                        </div>
                        <div class="card-body">
                            <div class="row g-4">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="form-label">Application Fee (USD)</label>
                                        <div class="input-group">
                                            <span class="input-group-text">$</span>
                                            <input type="number" class="form-control" name="application_fee" 
                                                   value="{{ $settings['application_fee'] ?? 50 }}" step="0.01" min="0">
                                        </div>
                                        <small class="text-muted">Fee charged per application submission</small>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="form-label">Currency</label>
                                        <select class="form-select" name="currency">
                                            <option value="USD" {{ ($settings['currency'] ?? 'USD') == 'USD' ? 'selected' : '' }}>USD - US Dollar</option>
                                            <option value="XAF" {{ ($settings['currency'] ?? 'USD') == 'XAF' ? 'selected' : '' }}>XAF - CFA Franc</option>
                                            <option value="EUR" {{ ($settings['currency'] ?? 'USD') == 'EUR' ? 'selected' : '' }}>EUR - Euro</option>
                                            <option value="GBP" {{ ($settings['currency'] ?? 'USD') == 'GBP' ? 'selected' : '' }}>GBP - British Pound</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="form-label">Payment Methods</label>
                                        <select class="form-select" name="payment_methods">
                                            <option value="notchpay_all" {{ ($settings['payment_methods'] ?? 'notchpay_all') == 'notchpay_all' ? 'selected' : '' }}>All Methods (Mobile, Card, USSD)</option>
                                            <option value="notchpay_mobile" {{ ($settings['payment_methods'] ?? '') == 'notchpay_mobile' ? 'selected' : '' }}>Mobile Money Only</option>
                                            <option value="notchpay_card" {{ ($settings['payment_methods'] ?? '') == 'notchpay_card' ? 'selected' : '' }}>Card Only</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="form-label">Max Applications Per Student</label>
                                        <input type="number" class="form-control" name="max_applications_per_student" 
                                               value="{{ $settings['max_applications_per_student'] ?? 10 }}" min="1" max="100">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Notch Pay Settings -->
                    <div class="card mb-4">
                        <div class="card-header">
                            <i class="fas fa-exchange-alt"></i>
                            <h5>Notch Pay Configuration</h5>
                        </div>
                        <div class="card-body">
                            <div class="alert alert-info">
                                <i class="fas fa-info-circle"></i>
                                Configure your Notch Pay API keys in the <code>.env</code> file. 
                                Keys set here will override environment variables for testing.
                            </div>
                            <div class="row g-4">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="form-label">Notch Pay Public Key</label>
                                        <input type="text" class="form-control" name="notchpay_public_key" 
                                               value="{{ $settings['notchpay_public_key'] ?? '' }}" 
                                               placeholder="pk_live_..." readonly>
                                        <small class="text-muted">Set via NOTCHPAY_PUBLIC_KEY in .env</small>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="form-label">Test Mode</label>
                                        <div class="form-check form-switch mt-2">
                                            <input type="checkbox" class="form-check-input" name="maintenance_mode" value="1" 
                                                   {{ isset($settings['maintenance_mode']) && $settings['maintenance_mode'] ? 'checked' : '' }}>
                                            <label class="form-check-label">Enable Test Mode (no real charges)</label>
                                        </div>
                                        <small class="text-muted">Set NOTCHPAY_TEST_MODE=true in .env for test mode</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Application Settings -->
                    <div class="card mb-4">
                        <div class="card-header">
                            <i class="fas fa-file-alt"></i>
                            <h5>Application Settings</h5>
                        </div>
                        <div class="card-body">
                            <div class="row g-4">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="form-label">Auto-Delete Drafts After (Days)</label>
                                        <input type="number" class="form-control" name="draft_expiry_days" 
                                               value="{{ $settings['draft_expiry_days'] ?? 30 }}" min="1">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="form-label">Payment Timeout (Minutes)</label>
                                        <input type="number" class="form-control" name="payment_timeout_minutes" 
                                               value="{{ $settings['payment_timeout_minutes'] ?? 30 }}" min="5">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary btn-lg w-100">
                        <i class="fas fa-save"></i> Save All Settings
                    </button>
                </div>

                <div class="col-lg-4">
                    <div class="card mb-4">
                        <div class="card-header">
                            <i class="fas fa-info-circle"></i>
                            <h5>Quick Info</h5>
                        </div>
                        <div class="card-body">
                            <div class="info-list">
                                <div class="info-item">
                                    <span class="info-label">Fee per Application</span>
                                    <span class="info-value">${{ number_format($settings['application_fee'] ?? 50, 2) }}</span>
                                </div>
                                <div class="info-item">
                                    <span class="info-label">Payment Provider</span>
                                    <span class="info-value">Notch Pay</span>
                                </div>
                                <div class="info-item">
                                    <span class="info-label">Environment</span>
                                    <span class="info-value">{{ app()->environment() }}</span>
                                </div>
                                <div class="info-item">
                                    <span class="info-label">PHP Version</span>
                                    <span class="info-value">{{ PHP_VERSION }}</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card">
                        <div class="card-header">
                            <i class="fas fa-database"></i>
                            <h5>Database</h5>
                        </div>
                        <div class="card-body">
                            <a href="{{ route('admin.settings.backup') }}" class="btn btn-success w-100 mb-2">
                                <i class="fas fa-download"></i> Create Backup
                            </a>
                            <form action="{{ route('admin.settings.restore') }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                <div class="mb-2">
                                    <input type="file" class="form-control" name="backup_file" accept=".sql" required>
                                </div>
                                <button type="submit" class="btn btn-warning w-100">
                                    <i class="fas fa-upload"></i> Restore Backup
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>

@push('styles')
<style>
    .settings-container { background: #f0f2f5; min-height: 100vh; padding-bottom: 40px; }
    .page-header { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); padding: 30px 0; margin-bottom: 30px; }
    .header-content { display: flex; align-items: center; gap: 16px; }
    .header-icon { width: 56px; height: 56px; background: rgba(255,255,255,0.15); border-radius: 14px; display: flex; align-items: center; justify-content: center; font-size: 24px; color: white; }
    .header-title { color: white; font-size: 28px; font-weight: 700; margin: 0; }
    .header-subtitle { color: rgba(255,255,255,0.85); font-size: 15px; margin: 0; }
    .card { background: white; border-radius: 16px; box-shadow: 0 2px 10px rgba(0,0,0,0.04); border: 1px solid rgba(0,0,0,0.04); overflow: hidden; }
    .card-header { padding: 16px 24px; border-bottom: 1px solid rgba(0,0,0,0.04); display: flex; align-items: center; gap: 10px; background: #f8faff; }
    .card-header i { color: #667eea; font-size: 18px; }
    .card-header h5 { font-size: 16px; font-weight: 600; color: #1a1a2e; margin: 0; }
    .card-body { padding: 24px; }
    .form-label { font-weight: 500; color: #374151; font-size: 14px; margin-bottom: 6px; display: block; }
    .form-control, .form-select { border: 2px solid #e5e7eb; border-radius: 10px; padding: 10px 14px; font-size: 14px; transition: all 0.3s ease; }
    .form-control:focus, .form-select:focus { border-color: #667eea; box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.08); }
    .input-group { border-radius: 10px; overflow: hidden; }
    .input-group-text { background: #f8faff; border: 2px solid #e5e7eb; border-right: none; color: #667eea; }
    .text-muted { font-size: 12px; color: #6b7280; margin-top: 4px; display: block; }
    .btn-primary { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; border: none; border-radius: 10px; padding: 12px 24px; font-weight: 600; transition: all 0.3s ease; }
    .btn-primary:hover { transform: translateY(-2px); box-shadow: 0 8px 30px rgba(102, 126, 234, 0.4); }
    .info-list { display: flex; flex-direction: column; gap: 12px; }
    .info-item { display: flex; justify-content: space-between; align-items: center; padding: 8px 0; border-bottom: 1px solid rgba(0,0,0,0.03); }
    .info-label { font-size: 13px; color: #6b7280; }
    .info-value { font-size: 14px; font-weight: 600; color: #1a1a2e; }
    .form-check-input { width: 40px; height: 20px; cursor: pointer; }
    .form-check-label { font-size: 14px; color: #374151; margin-left: 8px; }
    .alert { border-radius: 10px; padding: 12px 16px; font-size: 13px; }
    .alert-info { background: #d1ecf1; color: #0c5460; border: 1px solid #bee5eb; }
    code { background: #f1f4ff; padding: 2px 8px; border-radius: 4px; font-size: 13px; }
</style>
@endpush
@endsection

