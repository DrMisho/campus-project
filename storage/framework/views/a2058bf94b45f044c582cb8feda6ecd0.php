<?php $__env->startSection('title', $college->name . ' — EduVerity'); ?>

<?php $__env->startSection('content'); ?>
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 lg:py-12">
    
    <nav aria-label="Breadcrumb" class="text-xs text-slate-500 flex items-center gap-2 mb-6">
        <a href="<?php echo e(route('colleges.index')); ?>" class="hover:text-navy-900">Colleges</a>
        <span aria-hidden="true">/</span>
        <a href="<?php echo e(route('colleges.index', ['state' => $college->state])); ?>" class="hover:text-navy-900"><?php echo e($college->state); ?></a>
        <span aria-hidden="true">/</span>
        <span class="text-slate-800 font-medium truncate"><?php echo e($college->name); ?></span>
    </nav>

    
    <div class="bg-white border border-slate-200 rounded-xl p-6 sm:p-8">
        <div class="flex flex-col lg:flex-row lg:items-start justify-between gap-6">
            <div class="flex items-start gap-4">
                <?php if($college->logoUrl()): ?>
                    <img src="<?php echo e($college->logoUrl()); ?>" alt="<?php echo e($college->name); ?> logo" class="w-16 h-16 rounded-xl object-cover border border-slate-200 shrink-0">
                <?php else: ?>
                    <div class="w-16 h-16 rounded-xl bg-navy-900 text-white font-display font-bold text-xl flex items-center justify-center shrink-0">
                        <?php echo e($college->initials()); ?>

                    </div>
                <?php endif; ?>
                <div>
                    <div class="flex flex-wrap items-center gap-x-2 gap-y-1 text-xs text-slate-500">
                        <span><?php echo e($college->institution_type); ?></span>
                        <span aria-hidden="true">&middot;</span>
                        <span><?php echo e($college->city ?? $college->district); ?>, <?php echo e($college->state); ?></span>
                        <?php if($college->established_year): ?>
                            <span aria-hidden="true">&middot;</span>
                            <span>Est. <?php echo e($college->established_year); ?></span>
                        <?php endif; ?>
                        <span aria-hidden="true">&middot;</span>
                        <?php if($college->is_verified): ?>
                            <span class="font-semibold text-emerald-700">Verified (<?php echo e(ucfirst(str_replace('_', ' ', $college->verification_status))); ?>)</span>
                        <?php else: ?>
                            <span class="font-medium text-amber-700">Unverified Registry Entry</span>
                        <?php endif; ?>
                    </div>

                    <h1 class="mt-2 text-2xl sm:text-3xl font-display font-bold text-navy-900 tracking-tight">
                        <?php echo e($college->name); ?>

                    </h1>

                    <?php if($college->university_affiliation): ?>
                        <p class="mt-1.5 text-sm text-slate-600">
                            Affiliated to <span class="font-medium text-slate-800"><?php echo e($college->university_affiliation); ?></span>
                        </p>
                    <?php endif; ?>
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-3 shrink-0">
                <?php if($college->website_url): ?>
                    <a href="<?php echo e($college->website_url); ?>" target="_blank" rel="noopener noreferrer"
                       class="inline-flex items-center gap-2 px-4 py-2 text-xs font-semibold text-navy-900 border border-slate-300 hover:bg-slate-50 rounded-lg transition-colors">
                        <span>Official Website</span>
                        <i data-lucide="external-link" class="w-3.5 h-3.5"></i>
                    </a>
                <?php endif; ?>
                <a href="<?php echo e(auth()->check() ? (auth()->user()->isAdmin() ? route('admin.colleges.edit', $college) : route('student.dashboard')) : route('register')); ?>"
                   class="inline-flex items-center gap-2 px-4 py-2 text-xs font-semibold text-white bg-verity-600 hover:bg-verity-700 rounded-lg transition-colors">
                    <span><?php echo e(auth()->check() && auth()->user()->isAdmin() ? 'Edit in Admin' : 'Check Fit in Student Portal'); ?></span>
                </a>
            </div>
        </div>

        
        <dl class="mt-8 pt-6 border-t border-slate-100 grid grid-cols-2 lg:grid-cols-4 gap-6">
            <div>
                <dt class="text-xs text-slate-500">Annual Tuition Range</dt>
                <dd class="mt-1 text-lg font-display font-bold text-navy-900 tabular-nums"><?php echo e($college->formattedTuitionRange()); ?></dd>
            </div>
            <div>
                <dt class="text-xs text-slate-500">Hostel Fee (Annual)</dt>
                <dd class="mt-1 text-lg font-display font-bold text-navy-900 tabular-nums">
                    <?php echo e($college->hostel_fee_annual_inr ? '₹' . number_format($college->hostel_fee_annual_inr) . ' / yr' : 'Not reported'); ?>

                </dd>
            </div>
            <div>
                <dt class="text-xs text-slate-500">Average Placement</dt>
                <dd class="mt-1 text-lg font-display font-bold text-verity-600 tabular-nums">
                    <?php echo e($college->avg_placement_lpa ? '₹' . number_format((float) $college->avg_placement_lpa, 2) . ' LPA' : 'Pending'); ?>

                </dd>
            </div>
            <div>
                <dt class="text-xs text-slate-500">Placement Rate</dt>
                <dd class="mt-1 text-lg font-display font-bold text-navy-900 tabular-nums">
                    <?php echo e($college->placement_rate_percent ? number_format((float) $college->placement_rate_percent, 1) . '%' : 'Pending'); ?>

                </dd>
            </div>
        </dl>
    </div>

    
    <div class="mt-8 grid grid-cols-1 lg:grid-cols-12 gap-8">
        <div class="lg:col-span-8 space-y-8">
            
            <section class="bg-white border border-slate-200 rounded-xl p-6 sm:p-7">
                <h2 class="text-lg font-display font-bold text-navy-900">Campus Overview</h2>
                <p class="mt-3 text-sm sm:text-base text-slate-600 leading-relaxed">
                    <?php echo e($college->description ?: 'Detailed campus description is being enriched from AICTE and verified audit records.'); ?>

                </p>

                <?php if(!empty($college->streams)): ?>
                    <div class="mt-6 pt-5 border-t border-slate-100">
                        <h3 class="text-xs font-semibold text-slate-500 mb-2">Academic Streams</h3>
                        <p class="text-sm font-medium text-navy-900"><?php echo e(implode(' · ', $college->streams)); ?></p>
                    </div>
                <?php endif; ?>

                <?php if(!empty($college->facilities_summary)): ?>
                    <div class="mt-6 pt-5 border-t border-slate-100">
                        <h3 class="text-xs font-semibold text-slate-500 mb-3">Campus Facilities</h3>
                        <div class="grid grid-cols-2 sm:grid-cols-3 gap-3 text-sm">
                            <?php $__currentLoopData = $college->facilities_summary; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $facility => $available): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <div class="flex items-center gap-2 <?php echo e($available ? 'text-slate-800' : 'text-slate-400'); ?>">
                                    <i data-lucide="<?php echo e($available ? 'check' : 'minus'); ?>" class="w-4 h-4 <?php echo e($available ? 'text-verity-600' : 'text-slate-400'); ?>"></i>
                                    <span class="capitalize"><?php echo e(str_replace('_', ' ', $facility)); ?></span>
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    </div>
                <?php endif; ?>
            </section>

            
            <?php
                $gallery = $college->getMedia('campus_gallery');
            ?>
            <?php if($gallery->isNotEmpty()): ?>
                <section class="bg-white border border-slate-200 rounded-xl p-6 sm:p-7" x-data="{ activePhoto: null }">
                    <h2 class="text-lg font-display font-bold text-navy-900 mb-4">Campus Gallery</h2>
                    <div class="grid grid-cols-2 sm:grid-cols-3 gap-4">
                        <?php $__currentLoopData = $gallery; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $media): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <button type="button" @click="activePhoto = '<?php echo e($media->getUrl()); ?>'" class="group relative aspect-[3/2] rounded-lg overflow-hidden border border-slate-200 focus:outline-none focus:ring-2 focus:ring-verity-600">
                                <img src="<?php echo e($media->getUrl('thumb')); ?>" alt="<?php echo e($college->name); ?> campus photo" class="w-full h-full object-cover group-hover:scale-105 transition-transform">
                            </button>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>

                    <div x-show="activePhoto" x-cloak @keydown.escape.window="activePhoto = null" class="fixed inset-0 z-50 bg-slate-950/80 flex items-center justify-center p-4" @click.self="activePhoto = null">
                        <div class="max-w-4xl w-full relative">
                            <button type="button" @click="activePhoto = null" aria-label="Close photo" class="absolute -top-10 right-0 text-white hover:text-slate-200 text-sm font-medium">
                                Close &times;
                            </button>
                            <img :src="activePhoto" alt="<?php echo e($college->name); ?> gallery preview" class="w-full max-h-[80vh] object-contain rounded-lg bg-slate-900">
                        </div>
                    </div>
                </section>
            <?php endif; ?>

            
            <section class="bg-white border border-slate-200 rounded-xl overflow-hidden">
                <div class="px-6 py-5 border-b border-slate-200 flex items-center justify-between">
                    <h2 class="text-lg font-display font-bold text-navy-900">Offered Programs &amp; Courses</h2>
                    <span class="text-xs text-slate-500 tabular-nums"><?php echo e($college->programs->count()); ?> courses</span>
                </div>

                <?php if($college->programs->isEmpty()): ?>
                    <div class="p-6 text-sm text-slate-500">No individual programs listed yet for this institution.</div>
                <?php else: ?>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-sm">
                            <thead class="bg-slate-50 border-b border-slate-200 text-xs text-slate-600">
                                <tr>
                                    <th class="px-6 py-3 font-semibold">Program Name</th>
                                    <th class="px-4 py-3 font-semibold">Level</th>
                                    <th class="px-4 py-3 font-semibold text-right">Intake</th>
                                    <th class="px-4 py-3 font-semibold text-right">Annual Fee</th>
                                    <th class="px-6 py-3 font-semibold text-right">Duration</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                <?php $__currentLoopData = $college->programs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $program): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <tr class="hover:bg-slate-50/70">
                                        <td class="px-6 py-3.5 font-medium text-navy-900"><?php echo e($program->name); ?></td>
                                        <td class="px-4 py-3.5 text-xs text-slate-600"><?php echo e($program->level); ?></td>
                                        <td class="px-4 py-3.5 text-right tabular-nums text-slate-700"><?php echo e($program->intake_capacity ? number_format($program->intake_capacity) : '—'); ?></td>
                                        <td class="px-4 py-3.5 text-right tabular-nums font-medium text-navy-900"><?php echo e($program->annual_fee_inr ? '₹' . number_format($program->annual_fee_inr) : '—'); ?></td>
                                        <td class="px-6 py-3.5 text-right tabular-nums text-slate-600"><?php echo e($program->duration_years ? rtrim(rtrim((string) $program->duration_years, '0'), '.') . ' yrs' : '—'); ?></td>
                                    </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </section>
        </div>

        
        <aside class="lg:col-span-4 space-y-6">
            <div class="bg-white border border-slate-200 rounded-xl overflow-hidden">
                <div class="px-5 py-4 border-b border-slate-200">
                    <h2 class="text-sm font-display font-bold text-navy-900">Campus GeoTag Location</h2>
                    <p class="mt-1 text-xs text-slate-600">
                        <?php echo e($college->address ?: trim(($college->city ?? '') . ', ' . ($college->district ?? '') . ', ' . $college->state, ', ')); ?>

                        <?php if($college->pincode): ?>
                            — <?php echo e($college->pincode); ?>

                        <?php endif; ?>
                    </p>
                </div>

                <?php if($college->hasCoordinates()): ?>
                    <div id="college-detail-map" class="w-full h-64 z-10"></div>
                    <div class="px-5 py-3 bg-slate-50 border-t border-slate-200 flex items-center justify-between text-xs text-slate-600">
                        <span class="font-mono tabular-nums"><?php echo e(number_format((float) $college->latitude, 5)); ?>, <?php echo e(number_format((float) $college->longitude, 5)); ?></span>
                        <a href="https://www.openstreetmap.org/?mlat=<?php echo e($college->latitude); ?>&mlon=<?php echo e($college->longitude); ?>#map=15/<?php echo e($college->latitude); ?>/<?php echo e($college->longitude); ?>"
                           target="_blank" rel="noopener noreferrer" class="font-semibold text-verity-600 hover:underline">
                            Open Map &rarr;
                        </a>
                    </div>
                <?php else: ?>
                    <div class="p-6 text-xs text-slate-500">GeoTag coordinates have not been pinned for this campus yet.</div>
                <?php endif; ?>
            </div>

            <div class="bg-navy-900 text-white rounded-xl p-6">
                <h3 class="font-display font-bold text-lg">Is this campus right for your budget &amp; goals?</h3>
                <p class="mt-2 text-sm text-slate-300 leading-relaxed">
                    Set up your free student profile to calculate your exact distance from home, budget fit, and shortlist score without spam calls.
                </p>
                <a href="<?php echo e(auth()->check() ? route('student.dashboard') : route('register')); ?>"
                   class="mt-5 inline-flex w-full items-center justify-center gap-2 px-4 py-2.5 bg-verity-600 hover:bg-verity-500 text-white text-sm font-semibold rounded-lg transition-colors">
                    <span><?php echo e(auth()->check() ? 'Go to Student Dashboard' : 'Create Free Match Profile'); ?></span>
                    <i data-lucide="arrow-right" class="w-4 h-4"></i>
                </a>
            </div>
        </aside>
    </div>

    
    <?php if($relatedColleges->isNotEmpty()): ?>
        <section class="mt-12 pt-10 border-t border-slate-200">
            <h2 class="text-xl font-display font-bold text-navy-900 mb-6">More campuses in <?php echo e($college->state); ?></h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <?php $__currentLoopData = $relatedColleges; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $related): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <a href="<?php echo e(route('colleges.show', $related->slug)); ?>" class="block bg-white border border-slate-200 hover:border-slate-300 rounded-xl p-5 transition-colors">
                        <p class="text-xs text-slate-500"><?php echo e($related->city ?? $related->district); ?> &middot; <?php echo e($related->institution_type); ?></p>
                        <h3 class="mt-1.5 font-display font-bold text-base text-navy-900"><?php echo e($related->name); ?></h3>
                        <p class="mt-3 text-xs font-semibold text-verity-600 tabular-nums"><?php echo e($related->formattedTuitionRange()); ?></p>
                    </a>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </section>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php if($college->hasCoordinates()): ?>
<?php $__env->startPush('scripts'); ?>
<script>
document.addEventListener('DOMContentLoaded', () => {
    const el = document.getElementById('college-detail-map');
    if (!el || !window.L) return;

    const lat = <?php echo e((float) $college->latitude); ?>;
    const lng = <?php echo e((float) $college->longitude); ?>;
    const map = L.map(el).setView([lat, lng], 14);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '&copy; OpenStreetMap contributors',
    }).addTo(map);

    const icon = L.divIcon({
        className: 'eduverity-detail-pin',
        html: `<div style="width:18px;height:18px;border-radius:9999px;background:#0D9488;border:3px solid #ffffff;box-shadow:0 2px 8px rgba(15,41,74,0.45);"></div>`,
        iconSize: [18, 18],
        iconAnchor: [9, 9],
    });

    L.marker([lat, lng], { icon }).addTo(map).bindPopup(<?php echo json_encode($college->name, 15, 512) ?>).openPopup();
});
</script>
<?php $__env->stopPush(); ?>
<?php endif; ?>

<?php echo $__env->make('layouts.public', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /app/applet/resources/views/public/colleges/show.blade.php ENDPATH**/ ?>