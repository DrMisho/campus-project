<?php
    $isEdit = isset($college) && $college->exists;
    $selectedStreams = old('streams', $college->streams ?? []);
    $facilities = old('facilities_summary', $college->facilities_summary ?? [
        'hostel' => false,
        'labs' => false,
        'library' => false,
        'wifi' => false,
        'sports' => false,
        'incubation' => false,
    ]);
    $initialPrograms = old('programs', $isEdit ? $college->programs->map(fn ($p) => [
        'id' => $p->id,
        'name' => $p->name,
        'level' => $p->level,
        'stream' => $p->stream,
        'intake_capacity' => $p->intake_capacity,
        'annual_fee_inr' => $p->annual_fee_inr,
        'duration_years' => $p->duration_years,
    ])->values()->all() : []);
?>

<div
    class="space-y-6"
    x-data="adminCollegeForm({
        lat: <?php echo \Illuminate\Support\Js::from(old('latitude', $college->latitude ?? ''))->toHtml() ?>,
        lng: <?php echo \Illuminate\Support\Js::from(old('longitude', $college->longitude ?? ''))->toHtml() ?>,
        city: <?php echo \Illuminate\Support\Js::from(old('city', $college->city ?? ''))->toHtml() ?>,
        state: <?php echo \Illuminate\Support\Js::from(old('state', $college->state ?? ''))->toHtml() ?>,
        address: <?php echo \Illuminate\Support\Js::from(old('address', $college->address ?? ''))->toHtml() ?>,
        programs: <?php echo \Illuminate\Support\Js::from($initialPrograms)->toHtml() ?>,
    })"
>
    
    <section class="bg-white border border-slate-200 rounded-xl p-6">
        <h2 class="text-base font-display font-bold text-navy-900 pb-4 border-b border-slate-100">Basic Information</h2>

        <div class="mt-5 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
            <div class="lg:col-span-2">
                <label for="name" class="block text-xs font-medium text-slate-700 mb-1.5">College Name *</label>
                <input id="name" name="name" type="text" required value="<?php echo e(old('name', $college->name ?? '')); ?>"
                       class="w-full rounded-lg border-slate-300 text-sm focus:border-verity-600 focus:ring-verity-600">
            </div>

            <div>
                <label for="institution_type" class="block text-xs font-medium text-slate-700 mb-1.5">Institution Type *</label>
                <select id="institution_type" name="institution_type" required class="w-full rounded-lg border-slate-300 text-sm focus:border-verity-600 focus:ring-verity-600">
                    <?php $__currentLoopData = $institutionTypes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $type): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($type); ?>" <?php if(old('institution_type', $college->institution_type ?? 'Affiliated') === $type): echo 'selected'; endif; ?>><?php echo e($type); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>

            <div>
                <label for="university_affiliation" class="block text-xs font-medium text-slate-700 mb-1.5">University Affiliation</label>
                <input id="university_affiliation" name="university_affiliation" type="text" value="<?php echo e(old('university_affiliation', $college->university_affiliation ?? '')); ?>"
                       class="w-full rounded-lg border-slate-300 text-sm focus:border-verity-600 focus:ring-verity-600">
            </div>

            <div>
                <label for="external_aicte_id" class="block text-xs font-medium text-slate-700 mb-1.5">External AICTE ID</label>
                <input id="external_aicte_id" name="external_aicte_id" type="text" value="<?php echo e(old('external_aicte_id', $college->external_aicte_id ?? '')); ?>" placeholder="e.g., 1-44641241273"
                       class="w-full rounded-lg border-slate-300 text-sm font-mono focus:border-verity-600 focus:ring-verity-600">
            </div>

            <div>
                <label for="established_year" class="block text-xs font-medium text-slate-700 mb-1.5">Established Year</label>
                <input id="established_year" name="established_year" type="number" min="1750" max="<?php echo e(date('Y')); ?>" value="<?php echo e(old('established_year', $college->established_year ?? '')); ?>"
                       class="w-full rounded-lg border-slate-300 text-sm tabular-nums focus:border-verity-600 focus:ring-verity-600">
            </div>

            <div class="lg:col-span-2">
                <label for="website_url" class="block text-xs font-medium text-slate-700 mb-1.5">Official Website URL</label>
                <input id="website_url" name="website_url" type="url" value="<?php echo e(old('website_url', $college->website_url ?? '')); ?>" placeholder="https://example.edu.in"
                       class="w-full rounded-lg border-slate-300 text-sm focus:border-verity-600 focus:ring-verity-600">
            </div>

            <div>
                <label for="verification_status" class="block text-xs font-medium text-slate-700 mb-1.5">Verification Status</label>
                <select id="verification_status" name="verification_status" class="w-full rounded-lg border-slate-300 text-sm focus:border-verity-600 focus:ring-verity-600">
                    <?php $__currentLoopData = $verificationStatuses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $status): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($status); ?>" <?php if(old('verification_status', $college->verification_status ?? 'unverified') === $status): echo 'selected'; endif; ?>><?php echo e(ucfirst(str_replace('_', ' ', $status))); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>
        </div>

        <div class="mt-5">
            <label for="description" class="block text-xs font-medium text-slate-700 mb-1.5">Unbiased Campus Description</label>
            <textarea id="description" name="description" rows="3" class="w-full rounded-lg border-slate-300 text-sm focus:border-verity-600 focus:ring-verity-600"><?php echo e(old('description', $college->description ?? '')); ?></textarea>
        </div>

        <div class="mt-5 grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <p class="text-xs font-medium text-slate-700 mb-2">Offered Streams</p>
                <div class="flex flex-wrap gap-3">
                    <?php $__currentLoopData = $streamsList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $stream): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <label class="inline-flex items-center gap-2 text-xs text-slate-700">
                            <input type="checkbox" name="streams[]" value="<?php echo e($stream); ?>" <?php if(in_array($stream, $selectedStreams, true)): echo 'checked'; endif; ?>
                                   class="rounded border-slate-300 text-verity-600 focus:ring-verity-600">
                            <span><?php echo e($stream); ?></span>
                        </label>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>

            <div>
                <p class="text-xs font-medium text-slate-700 mb-2">Visibility &amp; Verification Flags</p>
                <div class="flex flex-wrap gap-5">
                    <label class="inline-flex items-center gap-2 text-xs font-medium text-slate-700">
                        <input type="hidden" name="is_active" value="0">
                        <input type="checkbox" name="is_active" value="1" <?php if(old('is_active', $college->is_active ?? true)): echo 'checked'; endif; ?>
                               class="rounded border-slate-300 text-verity-600 focus:ring-verity-600">
                        <span>Active in Public Directory</span>
                    </label>
                    <label class="inline-flex items-center gap-2 text-xs font-medium text-slate-700">
                        <input type="hidden" name="is_verified" value="0">
                        <input type="checkbox" name="is_verified" value="1" <?php if(old('is_verified', $college->is_verified ?? false)): echo 'checked'; endif; ?>
                               class="rounded border-slate-300 text-verity-600 focus:ring-verity-600">
                        <span>Verified Badge Enabled</span>
                    </label>
                </div>
            </div>
        </div>
    </section>

    
    <section class="bg-white border border-slate-200 rounded-xl p-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 pb-4 border-b border-slate-100">
            <div>
                <h2 class="text-base font-display font-bold text-navy-900">Location &amp; Interactive GeoTag Picker</h2>
                <p class="text-xs text-slate-500">Click or drag the map pin to set exact campus coordinates.</p>
            </div>
            <button type="button" @click="geocodeCampus()" :disabled="geocoding"
                    class="inline-flex items-center gap-1.5 px-3.5 py-2 text-xs font-semibold text-navy-900 bg-navy-50 hover:bg-navy-100 rounded-lg transition-colors whitespace-nowrap self-start sm:self-auto">
                <i data-lucide="map-pin" class="w-3.5 h-3.5"></i>
                <span x-text="geocoding ? 'Geocoding...' : 'Geocode from City/Address'"></span>
            </button>
        </div>

        <div class="mt-5 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <div>
                <label for="state" class="block text-xs font-medium text-slate-700 mb-1.5">State *</label>
                <select id="state" name="state" required x-model="state" class="w-full rounded-lg border-slate-300 text-sm focus:border-verity-600 focus:ring-verity-600">
                    <option value="">Select state</option>
                    <?php $__currentLoopData = $indianStates; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $st): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($st); ?>"><?php echo e($st); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>
            <div>
                <label for="district" class="block text-xs font-medium text-slate-700 mb-1.5">District</label>
                <input id="district" name="district" type="text" value="<?php echo e(old('district', $college->district ?? '')); ?>"
                       class="w-full rounded-lg border-slate-300 text-sm focus:border-verity-600 focus:ring-verity-600">
            </div>
            <div>
                <label for="city" class="block text-xs font-medium text-slate-700 mb-1.5">City</label>
                <input id="city" name="city" type="text" x-model="city"
                       class="w-full rounded-lg border-slate-300 text-sm focus:border-verity-600 focus:ring-verity-600">
            </div>
            <div>
                <label for="pincode" class="block text-xs font-medium text-slate-700 mb-1.5">Pincode</label>
                <input id="pincode" name="pincode" type="text" value="<?php echo e(old('pincode', $college->pincode ?? '')); ?>"
                       class="w-full rounded-lg border-slate-300 text-sm font-mono focus:border-verity-600 focus:ring-verity-600">
            </div>
            <div class="sm:col-span-2">
                <label for="address" class="block text-xs font-medium text-slate-700 mb-1.5">Full Street Address</label>
                <input id="address" name="address" type="text" x-model="address"
                       class="w-full rounded-lg border-slate-300 text-sm focus:border-verity-600 focus:ring-verity-600">
            </div>
            <div>
                <label for="latitude" class="block text-xs font-medium text-slate-700 mb-1.5">Latitude</label>
                <input id="latitude" name="latitude" type="number" step="0.0000001" x-model="lat"
                       class="w-full rounded-lg border-slate-300 text-sm font-mono tabular-nums focus:border-verity-600 focus:ring-verity-600">
            </div>
            <div>
                <label for="longitude" class="block text-xs font-medium text-slate-700 mb-1.5">Longitude</label>
                <input id="longitude" name="longitude" type="number" step="0.0000001" x-model="lng"
                       class="w-full rounded-lg border-slate-300 text-sm font-mono tabular-nums focus:border-verity-600 focus:ring-verity-600">
            </div>
        </div>

        <p x-show="geoNotice" x-text="geoNotice" class="mt-2 text-xs text-slate-600"></p>
        <div id="admin-college-geotag-map" class="mt-4 w-full h-72 rounded-lg border border-slate-200 z-10"></div>
    </section>

    
    <section class="bg-white border border-slate-200 rounded-xl p-6">
        <h2 class="text-base font-display font-bold text-navy-900 pb-4 border-b border-slate-100">Financials &amp; Placement Outcomes</h2>

        <div class="mt-5 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
            <div>
                <label for="annual_tuition_min_inr" class="block text-xs font-medium text-slate-700 mb-1.5">Min Annual Tuition (₹)</label>
                <input id="annual_tuition_min_inr" name="annual_tuition_min_inr" type="number" min="0" value="<?php echo e(old('annual_tuition_min_inr', $college->annual_tuition_min_inr ?? '')); ?>"
                       class="w-full rounded-lg border-slate-300 text-sm tabular-nums focus:border-verity-600 focus:ring-verity-600">
            </div>
            <div>
                <label for="annual_tuition_max_inr" class="block text-xs font-medium text-slate-700 mb-1.5">Max Annual Tuition (₹)</label>
                <input id="annual_tuition_max_inr" name="annual_tuition_max_inr" type="number" min="0" value="<?php echo e(old('annual_tuition_max_inr', $college->annual_tuition_max_inr ?? '')); ?>"
                       class="w-full rounded-lg border-slate-300 text-sm tabular-nums focus:border-verity-600 focus:ring-verity-600">
            </div>
            <div>
                <label for="hostel_fee_annual_inr" class="block text-xs font-medium text-slate-700 mb-1.5">Annual Hostel Fee (₹)</label>
                <input id="hostel_fee_annual_inr" name="hostel_fee_annual_inr" type="number" min="0" value="<?php echo e(old('hostel_fee_annual_inr', $college->hostel_fee_annual_inr ?? '')); ?>"
                       class="w-full rounded-lg border-slate-300 text-sm tabular-nums focus:border-verity-600 focus:ring-verity-600">
            </div>
            <div>
                <label for="avg_placement_lpa" class="block text-xs font-medium text-slate-700 mb-1.5">Avg Placement (LPA)</label>
                <input id="avg_placement_lpa" name="avg_placement_lpa" type="number" step="0.01" min="0" value="<?php echo e(old('avg_placement_lpa', $college->avg_placement_lpa ?? '')); ?>"
                       class="w-full rounded-lg border-slate-300 text-sm tabular-nums focus:border-verity-600 focus:ring-verity-600">
            </div>
            <div>
                <label for="placement_rate_percent" class="block text-xs font-medium text-slate-700 mb-1.5">Placement Rate (%)</label>
                <input id="placement_rate_percent" name="placement_rate_percent" type="number" step="0.1" min="0" max="100" value="<?php echo e(old('placement_rate_percent', $college->placement_rate_percent ?? '')); ?>"
                       class="w-full rounded-lg border-slate-300 text-sm tabular-nums focus:border-verity-600 focus:ring-verity-600">
            </div>
        </div>

        <div class="mt-5 pt-4 border-t border-slate-100">
            <p class="text-xs font-medium text-slate-700 mb-2">Facilities Summary</p>
            <div class="flex flex-wrap gap-5">
                <?php $__currentLoopData = ['hostel' => 'Hostel', 'labs' => 'Modern Labs', 'library' => 'Library', 'wifi' => 'Campus Wi-Fi', 'sports' => 'Sports', 'incubation' => 'Startup Incubation']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <label class="inline-flex items-center gap-2 text-xs text-slate-700">
                        <input type="hidden" name="facilities_summary[<?php echo e($key); ?>]" value="0">
                        <input type="checkbox" name="facilities_summary[<?php echo e($key); ?>]" value="1" <?php if(!empty($facilities[$key])): echo 'checked'; endif; ?>
                               class="rounded border-slate-300 text-verity-600 focus:ring-verity-600">
                        <span><?php echo e($label); ?></span>
                    </label>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>
    </section>

    
    <section class="bg-white border border-slate-200 rounded-xl p-6">
        <h2 class="text-base font-display font-bold text-navy-900 pb-4 border-b border-slate-100">Media Uploads (Logo &amp; Campus Gallery)</h2>

        <div class="mt-5 grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label for="logo" class="block text-xs font-medium text-slate-700 mb-1.5">College Logo (Single Image, max 5MB)</label>
                <input id="logo" name="logo" type="file" accept="image/jpeg,image/png,image/webp"
                       class="w-full text-xs text-slate-600 file:mr-3 file:py-2 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-navy-50 file:text-navy-900">
                <?php if($isEdit && $college->logoUrl()): ?>
                    <div class="mt-3 flex items-center gap-3">
                        <img src="<?php echo e($college->logoUrl()); ?>" alt="Current logo" class="w-12 h-12 rounded-lg object-cover border border-slate-200">
                        <span class="text-xs text-slate-500">Current uploaded logo</span>
                    </div>
                <?php endif; ?>
            </div>

            <div>
                <label for="campus_gallery" class="block text-xs font-medium text-slate-700 mb-1.5">Campus Gallery Photos (Multiple, max 5MB each)</label>
                <input id="campus_gallery" name="campus_gallery[]" type="file" multiple accept="image/jpeg,image/png,image/webp"
                       class="w-full text-xs text-slate-600 file:mr-3 file:py-2 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-verity-50 file:text-verity-700">
            </div>
        </div>
    </section>

    
    <section class="bg-white border border-slate-200 rounded-xl p-6">
        <div class="flex items-center justify-between pb-4 border-b border-slate-100">
            <div>
                <h2 class="text-base font-display font-bold text-navy-900">Programs &amp; Courses</h2>
                <p class="text-xs text-slate-500">Manage undergraduate, postgraduate, and diploma courses offered at this campus.</p>
            </div>
            <button type="button" @click="addProgram()" class="px-3.5 py-2 text-xs font-semibold text-white bg-navy-900 hover:bg-navy-800 rounded-lg">
                + Add Program
            </button>
        </div>

        <div class="mt-4 space-y-3">
            <template x-if="programs.length === 0">
                <p class="text-xs text-slate-500 py-3">No courses added yet. Click "+ Add Program" to add one.</p>
            </template>

            <template x-for="(prog, idx) in programs" :key="idx">
                <div class="grid grid-cols-1 md:grid-cols-12 gap-3 items-end pb-3 border-b border-slate-100">
                    <input type="hidden" :name="`programs[${idx}][id]`" :value="prog.id || ''">
                    <div class="md:col-span-4">
                        <label class="block text-[11px] font-medium text-slate-600 mb-1">Course Name *</label>
                        <input type="text" :name="`programs[${idx}][name]`" x-model="prog.name" required placeholder="e.g., B.Tech Computer Science"
                               class="w-full rounded-lg border-slate-300 text-xs focus:border-verity-600 focus:ring-verity-600">
                    </div>
                    <div class="md:col-span-2">
                        <label class="block text-[11px] font-medium text-slate-600 mb-1">Level</label>
                        <select :name="`programs[${idx}][level]`" x-model="prog.level" class="w-full rounded-lg border-slate-300 text-xs">
                            <option value="UNDER GRADUATE">UNDER GRADUATE</option>
                            <option value="POST GRADUATE">POST GRADUATE</option>
                            <option value="DIPLOMA">DIPLOMA</option>
                        </select>
                    </div>
                    <div class="md:col-span-2">
                        <label class="block text-[11px] font-medium text-slate-600 mb-1">Stream</label>
                        <input type="text" :name="`programs[${idx}][stream]`" x-model="prog.stream" placeholder="Engineering"
                               class="w-full rounded-lg border-slate-300 text-xs">
                    </div>
                    <div class="md:col-span-1">
                        <label class="block text-[11px] font-medium text-slate-600 mb-1">Intake</label>
                        <input type="number" :name="`programs[${idx}][intake_capacity]`" x-model="prog.intake_capacity" min="1"
                               class="w-full rounded-lg border-slate-300 text-xs tabular-nums">
                    </div>
                    <div class="md:col-span-2">
                        <label class="block text-[11px] font-medium text-slate-600 mb-1">Fee (₹/yr)</label>
                        <input type="number" :name="`programs[${idx}][annual_fee_inr]`" x-model="prog.annual_fee_inr" min="0"
                               class="w-full rounded-lg border-slate-300 text-xs tabular-nums">
                    </div>
                    <div class="md:col-span-1 text-right">
                        <button type="button" @click="programs.splice(idx, 1)" class="py-2 text-xs font-semibold text-red-600 hover:text-red-700">
                            Remove
                        </button>
                    </div>
                </div>
            </template>
        </div>
    </section>

    <div class="flex items-center justify-end gap-3">
        <a href="<?php echo e(route('admin.colleges.index')); ?>" class="px-4 py-2.5 text-sm font-medium text-slate-700 border border-slate-300 hover:bg-slate-50 rounded-lg">
            Cancel
        </a>
        <button type="submit" class="px-6 py-2.5 bg-verity-600 hover:bg-verity-700 text-white text-sm font-semibold rounded-lg transition-colors">
            <?php echo e($isEdit ? 'Save College Changes' : 'Create College'); ?>

        </button>
    </div>
</div>

<?php $__env->startPush('scripts'); ?>
<script>
document.addEventListener('alpine:init', () => {
    Alpine.data('adminCollegeForm', (initial) => ({
        lat: initial.lat ?? '',
        lng: initial.lng ?? '',
        city: initial.city ?? '',
        state: initial.state ?? '',
        address: initial.address ?? '',
        programs: initial.programs || [],
        geocoding: false,
        geoNotice: '',
        map: null,
        marker: null,

        init() {
            this.$nextTick(() => this.initMap());
        },

        initMap() {
            const el = document.getElementById('admin-college-geotag-map');
            if (!el || !window.L) return;

            const startLat = this.lat ? parseFloat(this.lat) : 20.5937;
            const startLng = this.lng ? parseFloat(this.lng) : 78.9629;
            const startZoom = this.lat && this.lng ? 13 : 5;

            this.map = L.map(el).setView([startLat, startLng], startZoom);
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 19,
                attribution: '&copy; OpenStreetMap contributors',
            }).addTo(this.map);

            if (this.lat && this.lng) {
                this.setPin(startLat, startLng);
            }

            this.map.on('click', (e) => {
                this.setPin(e.latlng.lat, e.latlng.lng);
            });
        },

        setPin(lat, lng) {
            this.lat = Number(lat).toFixed(7);
            this.lng = Number(lng).toFixed(7);

            const icon = L.divIcon({
                className: 'eduverity-admin-pin',
                html: `<div style="width:16px;height:16px;border-radius:9999px;background:#0D9488;border:3px solid #0F294A;box-shadow:0 2px 6px rgba(15,41,74,0.45);"></div>`,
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

        async geocodeCampus() {
            const query = [this.address, this.city, this.state, 'India'].filter(Boolean).join(', ');
            if (!query || query === 'India') {
                this.geoNotice = 'Fill in City or State before geocoding.';
                return;
            }
            this.geocoding = true;
            this.geoNotice = '';
            try {
                const res = await fetch(`https://nominatim.openstreetmap.org/search?format=json&limit=1&q=${encodeURIComponent(query)}`);
                const items = await res.json();
                if (items && items.length > 0) {
                    const lat = parseFloat(items[0].lat);
                    const lng = parseFloat(items[0].lon);
                    this.setPin(lat, lng);
                    this.map.setView([lat, lng], 14);
                    this.geoNotice = `Matched: ${items[0].display_name}`;
                } else {
                    this.geoNotice = 'No exact coordinate found—click directly on the map to drop a pin.';
                }
            } catch {
                this.geoNotice = 'Geocoding service unavailable. Click directly on the map instead.';
            } finally {
                this.geocoding = false;
            }
        },

        addProgram() {
            this.programs.push({
                id: '',
                name: '',
                level: 'UNDER GRADUATE',
                stream: '',
                intake_capacity: '',
                annual_fee_inr: '',
                duration_years: 4,
            });
        },
    }));
});
</script>
<?php $__env->stopPush(); ?>
<?php /**PATH /app/applet/resources/views/admin/colleges/_form.blade.php ENDPATH**/ ?>