<?php $__env->startSection('title', 'My Profile & GeoTag Preferences — EduVerity'); ?>
<?php $__env->startSection('page_title', 'My Academic, Budget & Location Profile'); ?>

<?php $__env->startSection('content'); ?>
<?php
    $existingExams = old('entrance_exams', $profile->entrance_exams ?? []);
    if (empty($existingExams)) {
        $existingExams = [['name' => '', 'score' => '']];
    }
    $selectedStates = old('preferred_states', $profile->preferred_states ?? []);
    $careerInterests = old('career_interests', $profile->career_interests ?? []);
    $skillTags = old('skill_tags', $profile->skill_tags ?? []);
?>

<form
    method="POST"
    action="<?php echo e(route('student.profile.update')); ?>"
    enctype="multipart/form-data"
    class="space-y-6"
    x-data="studentProfileForm({
        exams: <?php echo \Illuminate\Support\Js::from(array_values($existingExams))->toHtml() ?>,
        lat: <?php echo \Illuminate\Support\Js::from(old('home_latitude', $profile->home_latitude))->toHtml() ?>,
        lng: <?php echo \Illuminate\Support\Js::from(old('home_longitude', $profile->home_longitude))->toHtml() ?>,
        city: <?php echo \Illuminate\Support\Js::from(old('home_city', $profile->home_city))->toHtml() ?>,
        state: <?php echo \Illuminate\Support\Js::from(old('home_state', $profile->home_state))->toHtml() ?>,
        interests: <?php echo \Illuminate\Support\Js::from(array_values($careerInterests))->toHtml() ?>,
        skills: <?php echo \Illuminate\Support\Js::from(array_values($skillTags))->toHtml() ?>,
    })"
>
    <?php echo csrf_field(); ?>
    <?php echo method_field('PUT'); ?>

    <?php if($errors->any()): ?>
        <div class="rounded-lg bg-red-50 border border-red-200 px-4 py-3 text-sm text-red-800">
            <ul class="list-disc list-inside space-y-0.5 text-xs">
                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li><?php echo e($error); ?></li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
        </div>
    <?php endif; ?>

    
    <section class="bg-white border border-slate-200 rounded-xl p-6">
        <h2 class="text-base font-display font-bold text-navy-900 pb-4 border-b border-slate-100">Account Details</h2>

        <div class="mt-5 grid grid-cols-1 md:grid-cols-3 gap-5">
            <div>
                <label for="name" class="block text-xs font-medium text-slate-700 mb-1.5">Full Name</label>
                <input id="name" name="name" type="text" value="<?php echo e(old('name', $user->name)); ?>" required
                       class="w-full rounded-lg border-slate-300 text-sm focus:border-verity-600 focus:ring-verity-600">
            </div>
            <div>
                <label for="phone" class="block text-xs font-medium text-slate-700 mb-1.5">Phone Number (Private)</label>
                <input id="phone" name="phone" type="tel" value="<?php echo e(old('phone', $user->phone)); ?>" placeholder="+91 98XXXXXXXX"
                       class="w-full rounded-lg border-slate-300 text-sm focus:border-verity-600 focus:ring-verity-600">
            </div>
            <div>
                <label for="avatar" class="block text-xs font-medium text-slate-700 mb-1.5">Profile Photo (JPG/PNG/WebP)</label>
                <input id="avatar" name="avatar" type="file" accept="image/jpeg,image/png,image/webp"
                       class="w-full text-xs text-slate-600 file:mr-3 file:py-2 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-navy-50 file:text-navy-900 hover:file:bg-navy-100">
            </div>
        </div>
    </section>

    
    <section class="bg-white border border-slate-200 rounded-xl p-6">
        <h2 class="text-base font-display font-bold text-navy-900 pb-4 border-b border-slate-100">Academic Background</h2>

        <div class="mt-5 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
            <div>
                <label for="current_education_level" class="block text-xs font-medium text-slate-700 mb-1.5">Current Education Level</label>
                <select id="current_education_level" name="current_education_level" class="w-full rounded-lg border-slate-300 text-sm focus:border-verity-600 focus:ring-verity-600">
                    <option value="">Select level</option>
                    <?php $__currentLoopData = $educationLevels; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $level): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($level); ?>" <?php if(old('current_education_level', $profile->current_education_level) === $level): echo 'selected'; endif; ?>><?php echo e($level); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>

            <div>
                <label for="academic_stream" class="block text-xs font-medium text-slate-700 mb-1.5">Target Academic Stream</label>
                <select id="academic_stream" name="academic_stream" class="w-full rounded-lg border-slate-300 text-sm focus:border-verity-600 focus:ring-verity-600">
                    <option value="">Select stream</option>
                    <?php $__currentLoopData = $streams; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $stream): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($stream); ?>" <?php if(old('academic_stream', $profile->academic_stream) === $stream): echo 'selected'; endif; ?>><?php echo e($stream); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>

            <div>
                <label for="academic_percentage" class="block text-xs font-medium text-slate-700 mb-1.5">Aggregate Percentage (%)</label>
                <input id="academic_percentage" name="academic_percentage" type="number" step="0.01" min="0" max="100"
                       value="<?php echo e(old('academic_percentage', $profile->academic_percentage)); ?>" placeholder="e.g., 89.5"
                       class="w-full rounded-lg border-slate-300 text-sm tabular-nums focus:border-verity-600 focus:ring-verity-600">
            </div>

            <div>
                <label for="expected_graduation_year" class="block text-xs font-medium text-slate-700 mb-1.5">Expected Graduation Year</label>
                <input id="expected_graduation_year" name="expected_graduation_year" type="number" min="<?php echo e(date('Y')); ?>" max="<?php echo e(date('Y') + 12); ?>"
                       value="<?php echo e(old('expected_graduation_year', $profile->expected_graduation_year)); ?>" placeholder="e.g., 2030"
                       class="w-full rounded-lg border-slate-300 text-sm tabular-nums focus:border-verity-600 focus:ring-verity-600">
            </div>
        </div>

        
        <div class="mt-6 pt-5 border-t border-slate-100">
            <div class="flex items-center justify-between mb-3">
                <h3 class="text-xs font-semibold text-slate-700">Entrance Exams &amp; Ranks (JEE, NEET, KCET, MHT-CET, CUET, CAT)</h3>
                <button type="button" @click="exams.push({ name: '', score: '' })" class="text-xs font-semibold text-verity-600 hover:text-verity-700">
                    + Add Exam
                </button>
            </div>
            <div class="space-y-2.5">
                <template x-for="(exam, index) in exams" :key="index">
                    <div class="grid grid-cols-1 sm:grid-cols-12 gap-3 items-center">
                        <div class="sm:col-span-5">
                            <input type="text" :name="`entrance_exams[${index}][name]`" x-model="exam.name" placeholder="Exam name (e.g., JEE Main)"
                                   class="w-full rounded-lg border-slate-300 text-sm focus:border-verity-600 focus:ring-verity-600">
                        </div>
                        <div class="sm:col-span-5">
                            <input type="text" :name="`entrance_exams[${index}][score]`" x-model="exam.score" placeholder="Score / Percentile / Rank"
                                   class="w-full rounded-lg border-slate-300 text-sm focus:border-verity-600 focus:ring-verity-600">
                        </div>
                        <div class="sm:col-span-2 text-right">
                            <button type="button" @click="exams.splice(index, 1)" x-show="exams.length > 1" class="text-xs font-medium text-red-600 hover:text-red-700">
                                Remove
                            </button>
                        </div>
                    </div>
                </template>
            </div>
        </div>
    </section>

    
    <section class="bg-white border border-slate-200 rounded-xl p-6">
        <h2 class="text-base font-display font-bold text-navy-900 pb-4 border-b border-slate-100">Annual Budget (INR) &amp; Preferred States</h2>

        <div class="mt-5 grid grid-cols-1 sm:grid-cols-2 gap-5">
            <div>
                <label for="annual_budget_min_inr" class="block text-xs font-medium text-slate-700 mb-1.5">Minimum Annual Tuition Budget (₹)</label>
                <input id="annual_budget_min_inr" name="annual_budget_min_inr" type="number" min="0" step="10000"
                       value="<?php echo e(old('annual_budget_min_inr', $profile->annual_budget_min_inr)); ?>" placeholder="e.g., 100000"
                       class="w-full rounded-lg border-slate-300 text-sm tabular-nums focus:border-verity-600 focus:ring-verity-600">
            </div>
            <div>
                <label for="annual_budget_max_inr" class="block text-xs font-medium text-slate-700 mb-1.5">Maximum Annual Tuition Budget (₹)</label>
                <input id="annual_budget_max_inr" name="annual_budget_max_inr" type="number" min="0" step="10000"
                       value="<?php echo e(old('annual_budget_max_inr', $profile->annual_budget_max_inr)); ?>" placeholder="e.g., 350000"
                       class="w-full rounded-lg border-slate-300 text-sm tabular-nums focus:border-verity-600 focus:ring-verity-600">
            </div>
        </div>

        <div class="mt-5">
            <p class="text-xs font-medium text-slate-700 mb-2">Preferred Study States</p>
            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-2.5">
                <?php $__currentLoopData = $indianStates; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $st): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <label class="inline-flex items-center gap-2 text-xs text-slate-700">
                        <input type="checkbox" name="preferred_states[]" value="<?php echo e($st); ?>" <?php if(in_array($st, $selectedStates, true)): echo 'checked'; endif; ?>
                               class="rounded border-slate-300 text-verity-600 focus:ring-verity-600">
                        <span><?php echo e($st); ?></span>
                    </label>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>
    </section>

    
    <section class="bg-white border border-slate-200 rounded-xl p-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 pb-4 border-b border-slate-100">
            <div>
                <h2 class="text-base font-display font-bold text-navy-900">Home Location GeoTag (for Distance Calculation)</h2>
                <p class="text-xs text-slate-500">Click anywhere on the map or search your city to pin your home coordinates.</p>
            </div>
            <button type="button" @click="geocodeHome()" :disabled="geocoding"
                    class="inline-flex items-center gap-1.5 px-3.5 py-2 text-xs font-semibold text-navy-900 bg-navy-50 hover:bg-navy-100 rounded-lg transition-colors whitespace-nowrap self-start sm:self-auto">
                <i data-lucide="locate-fixed" class="w-3.5 h-3.5"></i>
                <span x-text="geocoding ? 'Locating...' : 'Pin From City Name'"></span>
            </button>
        </div>

        <div class="mt-5 grid grid-cols-1 sm:grid-cols-4 gap-4">
            <div>
                <label for="home_city" class="block text-xs font-medium text-slate-700 mb-1.5">Home City</label>
                <input id="home_city" name="home_city" type="text" x-model="city" placeholder="e.g., Bengaluru"
                       class="w-full rounded-lg border-slate-300 text-sm focus:border-verity-600 focus:ring-verity-600">
            </div>
            <div>
                <label for="home_state" class="block text-xs font-medium text-slate-700 mb-1.5">Home State</label>
                <select id="home_state" name="home_state" x-model="state" class="w-full rounded-lg border-slate-300 text-sm focus:border-verity-600 focus:ring-verity-600">
                    <option value="">Select state</option>
                    <?php $__currentLoopData = $indianStates; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $st): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($st); ?>"><?php echo e($st); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>
            <div>
                <label for="home_latitude" class="block text-xs font-medium text-slate-700 mb-1.5">Latitude</label>
                <input id="home_latitude" name="home_latitude" type="number" step="0.0000001" x-model="lat"
                       class="w-full rounded-lg border-slate-300 text-sm font-mono tabular-nums focus:border-verity-600 focus:ring-verity-600">
            </div>
            <div>
                <label for="home_longitude" class="block text-xs font-medium text-slate-700 mb-1.5">Longitude</label>
                <input id="home_longitude" name="home_longitude" type="number" step="0.0000001" x-model="lng"
                       class="w-full rounded-lg border-slate-300 text-sm font-mono tabular-nums focus:border-verity-600 focus:ring-verity-600">
            </div>
        </div>

        <p x-show="geoMessage" x-text="geoMessage" class="mt-2 text-xs text-slate-600"></p>
        <div id="student-home-map" class="mt-4 w-full h-72 rounded-lg border border-slate-200 z-10"></div>
    </section>

    
    <section class="bg-white border border-slate-200 rounded-xl p-6">
        <h2 class="text-base font-display font-bold text-navy-900 pb-4 border-b border-slate-100">Career Interests &amp; Skills</h2>

        <div class="mt-5 grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label for="interest-input" class="block text-xs font-medium text-slate-700 mb-1.5">Career Interests</label>
                <div class="flex gap-2">
                    <input id="interest-input" type="text" x-model="newInterest" @keydown.enter.prevent="addInterest()" placeholder="e.g., Software Engineering"
                           class="flex-1 rounded-lg border-slate-300 text-sm focus:border-verity-600 focus:ring-verity-600">
                    <button type="button" @click="addInterest()" class="px-3.5 py-2 text-xs font-semibold bg-slate-100 hover:bg-slate-200 text-navy-900 rounded-lg">Add</button>
                </div>
                <div class="mt-3 flex flex-wrap gap-2">
                    <template x-for="(item, i) in interests" :key="i">
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 bg-navy-50 text-navy-900 text-xs font-medium rounded-md">
                            <span x-text="item"></span>
                            <input type="hidden" name="career_interests[]" :value="item">
                            <button type="button" @click="interests.splice(i, 1)" aria-label="Remove interest" class="text-slate-400 hover:text-red-600">&times;</button>
                        </span>
                    </template>
                </div>
            </div>

            <div>
                <label for="skill-input" class="block text-xs font-medium text-slate-700 mb-1.5">Current Skills</label>
                <div class="flex gap-2">
                    <input id="skill-input" type="text" x-model="newSkill" @keydown.enter.prevent="addSkill()" placeholder="e.g., Python, Public Speaking"
                           class="flex-1 rounded-lg border-slate-300 text-sm focus:border-verity-600 focus:ring-verity-600">
                    <button type="button" @click="addSkill()" class="px-3.5 py-2 text-xs font-semibold bg-slate-100 hover:bg-slate-200 text-navy-900 rounded-lg">Add</button>
                </div>
                <div class="mt-3 flex flex-wrap gap-2">
                    <template x-for="(item, i) in skills" :key="i">
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 bg-verity-50 text-verity-700 text-xs font-medium rounded-md">
                            <span x-text="item"></span>
                            <input type="hidden" name="skill_tags[]" :value="item">
                            <button type="button" @click="skills.splice(i, 1)" aria-label="Remove skill" class="text-slate-400 hover:text-red-600">&times;</button>
                        </span>
                    </template>
                </div>
            </div>
        </div>
    </section>

    <div class="flex items-center justify-end gap-3">
        <a href="<?php echo e(route('student.dashboard')); ?>" class="px-4 py-2.5 text-sm font-medium text-slate-700 border border-slate-300 hover:bg-slate-50 rounded-lg">
            Cancel
        </a>
        <button type="submit" class="px-6 py-2.5 bg-verity-600 hover:bg-verity-700 text-white text-sm font-semibold rounded-lg transition-colors">
            Save Profile Preferences
        </button>
    </div>
</form>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
document.addEventListener('alpine:init', () => {
    Alpine.data('studentProfileForm', (initial) => ({
        exams: initial.exams || [],
        lat: initial.lat ?? '',
        lng: initial.lng ?? '',
        city: initial.city ?? '',
        state: initial.state ?? '',
        interests: initial.interests || [],
        skills: initial.skills || [],
        newInterest: '',
        newSkill: '',
        geocoding: false,
        geoMessage: '',
        map: null,
        marker: null,

        init() {
            this.$nextTick(() => this.initMap());
        },

        initMap() {
            const el = document.getElementById('student-home-map');
            if (!el || !window.L) return;

            const startLat = this.lat ? parseFloat(this.lat) : 20.5937;
            const startLng = this.lng ? parseFloat(this.lng) : 78.9629;
            const startZoom = this.lat && this.lng ? 11 : 5;

            this.map = L.map(el).setView([startLat, startLng], startZoom);
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 18,
                attribution: '&copy; OpenStreetMap contributors',
            }).addTo(this.map);

            if (this.lat && this.lng) {
                this.placeMarker(startLat, startLng);
            }

            this.map.on('click', (e) => {
                this.placeMarker(e.latlng.lat, e.latlng.lng);
            });
        },

        placeMarker(lat, lng) {
            this.lat = Number(lat).toFixed(7);
            this.lng = Number(lng).toFixed(7);

            const icon = L.divIcon({
                className: 'eduverity-home-pin',
                html: `<div style="width:16px;height:16px;border-radius:9999px;background:#0F294A;border:3px solid #14B8A6;box-shadow:0 2px 6px rgba(15,41,74,0.45);"></div>`,
                iconSize: [16, 16],
                iconAnchor: [8, 8],
            });

            if (this.marker) {
                this.marker.setLatLng([lat, lng]);
            } else {
                this.marker = L.marker([lat, lng], { draggable: true, icon }).addTo(this.map);
                this.marker.on('dragend', () => {
                    const pos = this.marker.getLatLng();
                    this.lat = Number(pos.lat).toFixed(7);
                    this.lng = Number(pos.lng).toFixed(7);
                });
            }
        },

        async geocodeHome() {
            const query = [this.city, this.state, 'India'].filter(Boolean).join(', ');
            if (!query || query === 'India') {
                this.geoMessage = 'Enter a city or state name first.';
                return;
            }
            this.geocoding = true;
            this.geoMessage = '';
            try {
                const res = await fetch(`https://nominatim.openstreetmap.org/search?format=json&limit=1&q=${encodeURIComponent(query)}`);
                const results = await res.json();
                if (results && results.length > 0) {
                    const lat = parseFloat(results[0].lat);
                    const lng = parseFloat(results[0].lon);
                    this.placeMarker(lat, lng);
                    this.map.setView([lat, lng], 12);
                    this.geoMessage = `Pinned coordinates for ${results[0].display_name}`;
                } else {
                    this.geoMessage = 'Location not found. Click directly on the map to pin your city.';
                }
            } catch {
                this.geoMessage = 'Geocoding unavailable right now. Click directly on the map to set your pin.';
            } finally {
                this.geocoding = false;
            }
        },

        addInterest() {
            const val = this.newInterest.trim();
            if (val && !this.interests.includes(val)) {
                this.interests.push(val);
            }
            this.newInterest = '';
        },

        addSkill() {
            const val = this.newSkill.trim();
            if (val && !this.skills.includes(val)) {
                this.skills.push(val);
            }
            this.newSkill = '';
        },
    }));
});
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.student', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /app/applet/resources/views/student/profile.blade.php ENDPATH**/ ?>