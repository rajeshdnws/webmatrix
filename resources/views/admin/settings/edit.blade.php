@extends('admin.layouts.app')

@section('header')
    <h1><i class="fas fa-cogs"></i> System Settings</h1>
@endsection

@section('content')
    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Configure System Settings</h3>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('admin.settings.update') }}">
                        @csrf
                        @method('PUT')

                        <div class="form-group">
                            <label for="site_name">Site Name</label>
                            <input id="site_name" type="text" class="form-control @error('site_name') is-invalid @enderror" name="site_name" value="{{ old('site_name', $siteName) }}" required>
                            @error('site_name')
                                <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="site_email">Site Email</label>
                            <input id="site_email" type="email" class="form-control @error('site_email') is-invalid @enderror" name="site_email" value="{{ old('site_email', $siteEmail) }}" required>
                            @error('site_email')
                                <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="support_phone">Support Phone</label>
                            <input id="support_phone" type="text" class="form-control @error('support_phone') is-invalid @enderror" name="support_phone" value="{{ old('support_phone', $supportPhone) }}">
                            @error('support_phone')
                                <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="homepage_title">Homepage Title</label>
                            <input id="homepage_title" type="text" class="form-control @error('homepage_title') is-invalid @enderror" name="homepage_title" value="{{ old('homepage_title', $homepageTitle) }}">
                            @error('homepage_title')
                                <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="meta_description">SEO Meta Description</label>
                            <textarea id="meta_description" class="form-control @error('meta_description') is-invalid @enderror" name="meta_description" rows="3">{{ old('meta_description', $metaDescription) }}</textarea>
                            @error('meta_description')
                                <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="meta_keywords">SEO Meta Keywords</label>
                            <input id="meta_keywords" type="text" class="form-control @error('meta_keywords') is-invalid @enderror" name="meta_keywords" value="{{ old('meta_keywords', $metaKeywords) }}">
                            @error('meta_keywords')
                                <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="copyright">Copyright Text</label>
                            <input id="copyright" type="text" class="form-control @error('copyright') is-invalid @enderror" name="copyright" value="{{ old('copyright', $copyrightText) }}">
                            @error('copyright')
                                <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                            @enderror
                        </div>

                        <div class="card card-secondary mb-4">
                            <div class="card-header">
                                <h3 class="card-title">SEO Preview</h3>
                            </div>
                            <div class="card-body">
                                <div class="border rounded p-4 bg-light text-dark">
                                    <div class="mb-2">
                                        <strong id="preview-title">{{ old('site_name', $siteName) }}</strong>
                                    </div>
                                    <div class="text-muted mb-3" id="preview-url">{{ request()->getHost() }}</div>
                                    <div id="preview-description">{{ old('meta_description', $metaDescription) }}</div>
                                </div>
                            </div>
                        </div>

                        <div class="form-group form-check">
                            <input id="maintenance_mode" type="checkbox" class="form-check-input" name="maintenance_mode" value="1" {{ old('maintenance_mode', $maintenanceMode) == '1' ? 'checked' : '' }}>
                            <label class="form-check-label" for="maintenance_mode">Enable Maintenance Mode</label>
                        </div>

                        <div class="form-group">
                            <button type="submit" class="btn btn-primary">Save Settings</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    @if (session('status'))
        <script>
            $(document).ready(function() {
                toastr.success('{{ session('status') }}');
            });
        </script>
    @endif

    <script>
        function updateSeoPreview() {
            var title = $('#site_name').val() || '{{ $siteName }}';
            var description = $('#meta_description').val() || '{{ $metaDescription }}';

            $('#preview-title').text(title);
            $('#preview-description').text(description);
        }

        $(document).ready(function() {
            $('#site_name, #meta_description').on('input', updateSeoPreview);
        });
    </script>
@endsection
