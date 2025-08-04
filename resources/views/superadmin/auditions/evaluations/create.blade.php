@extends('layouts.app')
@section('page-content')
<div class="row">
    <div class="col-12">
        <div class="card my-4">
            <div class="card-header p-0 position-relative mt-n4 mx-3 z-index-2">
                <div class="shadow-primary border-radius-lg pt-4 pb-3" style="background: linear-gradient(195deg, #42a5f5, #1e88e5);">
                    <h6 class="text-white text-capitalize ps-3">Evaluate Audition</h6>
                </div>
            </div>
            <div class="card-body px-4 pb-2">
                @if($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <!-- Auditionee Information -->
                <div class="row mb-4">
                    <div class="col-12">
                        <h6 class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 mb-3">Auditionee Information</h6>
                        <div class="row">
                            <div class="col-md-3">
                                <label class="form-label text-sm font-weight-bold">Name:</label>
                                <p class="text-sm">{{ $auditionRegistration->user->name }}</p>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label text-sm font-weight-bold">Program:</label>
                                <p class="text-sm">{{ $auditionRegistration->program }}</p>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label text-sm font-weight-bold">Year Level:</label>
                                <p class="text-sm">{{ $auditionRegistration->year_level }}</p>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label text-sm font-weight-bold">Gender:</label>
                                <p class="text-sm">{{ ucfirst($auditionRegistration->gender) }}</p>
                            </div>
                        </div>
                        @if($auditionRegistration->audition_details)
                            <div class="mt-3">
                                <label class="form-label text-sm font-weight-bold">Audition Details:</label>
                                <p class="text-sm">{{ $auditionRegistration->audition_details }}</p>
                            </div>
                        @endif
                    </div>
                </div>

                <form method="POST" action="{{ route('auditions.evaluations.store', $auditionRegistration) }}">
                    @csrf
                    
                    <!-- Scoring Section -->
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="technical_score" class="form-label">Technical Skills Score * (1-10)</label>
                                <select name="technical_score" id="technical_score" class="form-control @error('technical_score') is-invalid @enderror" required>
                                    <option value="">Select Score</option>
                                    @for($i = 1; $i <= 10; $i++)
                                        <option value="{{ $i }}" {{ old('technical_score') == $i ? 'selected' : '' }}>
                                            {{ $i }} - {{ $i <= 3 ? 'Poor' : ($i <= 5 ? 'Fair' : ($i <= 7 ? 'Good' : ($i <= 9 ? 'Very Good' : 'Excellent'))) }}
                                        </option>
                                    @endfor
                                </select>
                                @error('technical_score')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="performance_score" class="form-label">Performance Score * (1-10)</label>
                                <select name="performance_score" id="performance_score" class="form-control @error('performance_score') is-invalid @enderror" required>
                                    <option value="">Select Score</option>
                                    @for($i = 1; $i <= 10; $i++)
                                        <option value="{{ $i }}" {{ old('performance_score') == $i ? 'selected' : '' }}>
                                            {{ $i }} - {{ $i <= 3 ? 'Poor' : ($i <= 5 ? 'Fair' : ($i <= 7 ? 'Good' : ($i <= 9 ? 'Very Good' : 'Excellent'))) }}
                                        </option>
                                    @endfor
                                </select>
                                @error('performance_score')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="attitude_score" class="form-label">Attitude & Professionalism * (1-10)</label>
                                <select name="attitude_score" id="attitude_score" class="form-control @error('attitude_score') is-invalid @enderror" required>
                                    <option value="">Select Score</option>
                                    @for($i = 1; $i <= 10; $i++)
                                        <option value="{{ $i }}" {{ old('attitude_score') == $i ? 'selected' : '' }}>
                                            {{ $i }} - {{ $i <= 3 ? 'Poor' : ($i <= 5 ? 'Fair' : ($i <= 7 ? 'Good' : ($i <= 9 ? 'Very Good' : 'Excellent'))) }}
                                        </option>
                                    @endfor
                                </select>
                                @error('attitude_score')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Feedback Section -->
                    <div class="row mt-4">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="technical_feedback" class="form-label">Technical Skills Feedback</label>
                                <textarea name="technical_feedback" id="technical_feedback" rows="3" class="form-control @error('technical_feedback') is-invalid @enderror" 
                                          placeholder="Provide specific feedback on technical skills, technique, and execution">{{ old('technical_feedback') }}</textarea>
                                @error('technical_feedback')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="performance_feedback" class="form-label">Performance Feedback</label>
                                <textarea name="performance_feedback" id="performance_feedback" rows="3" class="form-control @error('performance_feedback') is-invalid @enderror" 
                                          placeholder="Provide feedback on stage presence, expression, and overall performance">{{ old('performance_feedback') }}</textarea>
                                @error('performance_feedback')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="attitude_feedback" class="form-label">Attitude & Professionalism Feedback</label>
                                <textarea name="attitude_feedback" id="attitude_feedback" rows="3" class="form-control @error('attitude_feedback') is-invalid @enderror" 
                                          placeholder="Provide feedback on attitude, professionalism, and teamwork">{{ old('attitude_feedback') }}</textarea>
                                @error('attitude_feedback')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Overall Feedback -->
                    <div class="form-group mt-4">
                        <label for="overall_feedback" class="form-label">Overall Feedback</label>
                        <textarea name="overall_feedback" id="overall_feedback" rows="4" class="form-control @error('overall_feedback') is-invalid @enderror" 
                                  placeholder="Provide comprehensive overall feedback, strengths, areas for improvement, and recommendations">{{ old('overall_feedback') }}</textarea>
                        @error('overall_feedback')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Recommendation -->
                    <div class="form-group mt-4">
                        <label for="recommendation" class="form-label">Recommendation *</label>
                        <select name="recommendation" id="recommendation" class="form-control @error('recommendation') is-invalid @enderror" required>
                            <option value="">Select Recommendation</option>
                            <option value="approve" {{ old('recommendation') == 'approve' ? 'selected' : '' }}>Approve - Accept the auditionee</option>
                            <option value="pending_approval" {{ old('recommendation') == 'pending_approval' ? 'selected' : '' }}>Pending Approval - Accept with conditions or additional requirements</option>
                            <option value="reject" {{ old('recommendation') == 'reject' ? 'selected' : '' }}>Reject - Do not accept the auditionee</option>
                        </select>
                        @error('recommendation')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Status -->
                    <div class="form-group mt-4">
                        <label for="status" class="form-label">Status *</label>
                        <select name="status" id="status" class="form-control @error('status') is-invalid @enderror" required>
                            <option value="">Select Status</option>
                            <option value="pending" {{ old('status', $auditionRegistration->status) == 'pending' ? 'selected' : '' }}>Pending - Under review or incomplete documents</option>
                            <option value="approved" {{ old('status') == 'approved' ? 'selected' : '' }}>Approved - Accepted into the program</option>
                            <option value="rejected" {{ old('status') == 'rejected' ? 'selected' : '' }}>Rejected - Not accepted</option>
                        </select>
                        @error('status')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex justify-content-end gap-2 mt-4">
                        <a href="{{ route('audition-registrations.show', $auditionRegistration) }}" class="btn btn-secondary">Cancel</a>
                        <button type="submit" class="btn btn-primary">Submit Evaluation</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
// Auto-calculate overall score preview
document.addEventListener('DOMContentLoaded', function() {
    const technicalScore = document.getElementById('technical_score');
    const performanceScore = document.getElementById('performance_score');
    const attitudeScore = document.getElementById('attitude_score');
    
    function calculateOverallScore() {
        const scores = [technicalScore.value, performanceScore.value, attitudeScore.value].filter(score => score !== '');
        if (scores.length > 0) {
            const average = scores.reduce((sum, score) => sum + parseInt(score), 0) / scores.length;
            return Math.round(average);
        }
        return null;
    }
    
    [technicalScore, performanceScore, attitudeScore].forEach(select => {
        select.addEventListener('change', function() {
            const overallScore = calculateOverallScore();
            if (overallScore) {
                console.log('Estimated Overall Score:', overallScore + '/10');
            }
        });
    });
});
</script>
@endsection 