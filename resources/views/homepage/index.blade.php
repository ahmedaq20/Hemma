@extends('layouts.app')

@section('content')

<?php
$pageTitle = 'إدارة محتوى الصفحة الرئيسية';

$sectionMeta = [
    'hero'     => ['icon' => 'ti-layout-navbar',  'label' => 'البانر الرئيسي',    'desc' => 'العنوان والشعار والنص الترحيبي'],
    'about'    => ['icon' => 'ti-info-circle',    'label' => 'من نحن',             'desc' => 'نص التعريف بالمنظمة ورؤيتها'],
    'stats'    => ['icon' => 'ti-chart-bar',      'label' => 'الإحصائيات',         'desc' => 'عنوان قسم الأرقام (البيانات من قاعدة البيانات)'],
    'programs' => ['icon' => 'ti-category',       'label' => 'برامجنا',            'desc' => 'عنوان ومحتوى بطاقات البرامج'],
    'map'      => ['icon' => 'ti-map',            'label' => 'الخريطة الجغرافية', 'desc' => 'عنوان قسم الخريطة التفاعلية'],
    'news'     => ['icon' => 'ti-news',           'label' => 'آخر الأخبار',        'desc' => 'عنوان وعناصر الأخبار والتحديثات'],
    'contact'  => ['icon' => 'ti-mail',           'label' => 'تواصل معنا',         'desc' => 'بيانات التواصل والعنوان'],
];
?>

<div class="row mb-4">
  <div class="col-12">
    <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">
      <div class="flex-grow-1">
        <h4 class="fw-bolder text-dark mb-1" style="font-size: 1.4rem; letter-spacing: -0.5px;">إدارة محتوى الصفحة الرئيسية</h4>
        <p class="text-secondary mb-0" style="font-size: 0.95rem;">تحكم في عرض وتعديل أقسام الصفحة الرئيسية العامة.</p>
      </div>
      <div class="d-flex align-items-center gap-2">
        <a href="{{ route('welcome') }}" target="_blank" class="btn px-4 py-2 d-flex align-items-center gap-2" style="background-color: #447ef2; color: #ffffff !important; border: none !important; border-radius: 6px; font-weight: 600; box-shadow: 0 4px 10px rgba(68, 126, 242, 0.25); letter-spacing: 0.3px;">
          <i class="ti ti-external-link fs-5"></i>
          <span>معاينة الصفحة</span>
        </a>
      </div>
    </div>
  </div>
</div>

@if(session('status'))
  <div class="alert alert-success alert-dismissible mb-4" role="alert">
    {{ session('status') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
  </div>
@endif
<style>
  .luxury-corp-card {
      background: #ffffff;
      border: 1px solid rgba(226, 232, 240, 0.9);
      border-radius: 16px;
      box-shadow: 0 10px 30px rgba(15, 23, 42, 0.03);
      position: relative;
      transition: all 0.4s cubic-bezier(0.2, 0.8, 0.2, 1);
      overflow: hidden;
      z-index: 1;
  }
  
  /* Status Accent Line */
  .luxury-corp-card::before {
      content: '';
      position: absolute;
      top: 0; bottom: 0; right: 0; width: 4px;
      background: var(--card-accent, #e2e8f0);
      transition: width 0.3s ease, background-color 0.3s ease;
      z-index: 2;
  }
  
  .luxury-corp-card:hover {
      box-shadow: 0 15px 40px rgba(15, 23, 42, 0.08);
      transform: translateY(-4px);
      border-color: rgba(203, 213, 225, 0.8);
  }
  
  .luxury-corp-card:hover::before {
      width: 6px;
  }

  .luxury-icon-box {
      width: 52px;
      height: 52px;
      border-radius: 14px;
      display: flex;
      align-items: center;
      justify-content: center;
      background: var(--icon-bg, #f8fafc);
      /* Premium inner border and shadow */
      border: 1px solid rgba(255, 255, 255, 0.9);
      box-shadow: inset 0 2px 10px rgba(255,255,255,0.6), 0 4px 12px rgba(0,0,0,0.03);
      transition: all 0.4s cubic-bezier(0.34, 1.56, 0.64, 1);
  }
  
  .luxury-corp-card:hover .luxury-icon-box {
      transform: translateY(-2px) scale(1.05);
      box-shadow: inset 0 2px 10px rgba(255,255,255,0.6), 0 8px 20px rgba(0,0,0,0.06);
  }

  .luxury-btn-edit {
      background: #65C4B7;
      border: none;
      color: #ffffff !important;
      font-weight: 600;
      font-size: 0.95rem;
      border-radius: 6px;
      transition: all 0.3s cubic-bezier(0.2, 0.8, 0.2, 1);
      box-shadow: 0 4px 10px rgba(16, 185, 129, 0.25);
      letter-spacing: 0.3px;
  }
  
  .luxury-btn-edit:hover {
      background: #059669;
      color: #ffffff !important;
      box-shadow: 0 6px 16px rgba(16, 185, 129, 0.4);
      transform: translateY(-2px);
  }
  
  .luxury-btn-toggle {
      background: #f1f5f9;
      border: 1px solid #e2e8f0;
      color: #64748b;
      border-radius: 8px;
      transition: all 0.2s ease;
      width: 34px;
      height: 34px;
      display: flex;
      align-items: center;
      justify-content: center;
  }
  
  .luxury-btn-toggle:hover {
      background: #e2e8f0;
      color: #334155;
  }
  
  .luxury-badge {
      font-size: 0.7rem;
      font-weight: 700;
      padding: 0.3em 0.7em;
      border-radius: 6px;
      letter-spacing: 0.2px;
      border: 1px solid rgba(0,0,0,0.05);
  }
  
  .luxury-footer {
      border-top: 1px solid rgba(226, 232, 240, 0.8);
      background: #fcfcfd;
  }
</style>

<div class="row g-4">
  @foreach ($sections as $section)
    <?php
      $meta        = $sectionMeta[$section->section_key] ?? ['icon' => 'ti-layout', 'label' => $section->section_key, 'desc' => ''];
      $visible     = $section->is_visible;
      // Refined corporate colors
      $iconBg      = $visible ? '#ecfdf5' : '#f8fafc';
      $iconColor   = $visible ? '#059669' : '#64748b';
      $accentColor = $visible ? '#10b981' : '#cbd5e1';
      $badgeClass  = $visible ? 'text-success bg-success' : 'text-secondary bg-secondary';
      $badgeText   = $visible ? 'مرئي' : 'مخفي';
      $eyeIcon     = $visible ? 'ti-eye-off' : 'ti-eye';
      $toggleTitle = $visible ? 'إخفاء القسم' : 'إظهار القسم';
    ?>

    <div class="col-12 col-md-6 col-xl-4">
      <div class="luxury-corp-card h-100 d-flex flex-column" style="--card-accent: {{ $accentColor }};">
        
        <div class="p-4 flex-grow-1">
          <!-- Header -->
          <div class="d-flex align-items-start justify-content-between mb-3">
            <div class="d-flex align-items-center gap-3">
               <div class="luxury-icon-box" style="--icon-bg: {{ $iconBg }}; color: {{ $iconColor }};">
                 <i class="ti {{ $meta['icon'] }} fs-4"></i>
               </div>
               <div>
                 <div class="d-flex align-items-center gap-2">
                   <h5 class="mb-0 fw-bold text-dark" style="letter-spacing: -0.2px;">{{ $meta['label'] }}</h5>
                   <span class="badge {{ $badgeClass }} bg-opacity-10 luxury-badge">{{ $badgeText }}</span>
                 </div>
               </div>
            </div>
            <!-- Toggle Button -->
            <form action="{{ route('homepage.toggle', $section) }}" method="POST" class="m-0">
              @csrf
              <button type="submit" class="luxury-btn-toggle" title="{{ $toggleTitle }}" data-bs-toggle="tooltip">
                <i class="ti {{ $eyeIcon }} fs-5"></i>
              </button>
            </form>
          </div>
          
          <!-- Body -->
          <p class="text-secondary mb-0" style="font-size: 0.9rem; line-height: 1.6;">
            {{ $meta['desc'] }}
          </p>
        </div>
        
        <!-- Footer -->
        <div class="luxury-footer p-3 px-4 d-flex align-items-center justify-content-between mt-auto">
           <!-- Meta Info -->
           <div class="d-flex align-items-center gap-2">
             @if($section->updatedBy)
                <div class="d-flex align-items-center justify-content-center rounded-circle bg-label-primary text-primary" style="width: 32px; height: 32px;">
                  <i class="ti ti-user fs-6"></i>
                </div>
                <div class="d-flex flex-column justify-content-center">
                   <span class="text-dark fw-semibold" style="font-size: 0.75rem;">آخر تعديل: {{ $section->updatedBy->name }}</span>
                   <span class="text-muted" style="font-size: 0.7rem;">{{ $section->updated_at->diffForHumans() }}</span>
                </div>
             @else
                <div class="d-flex align-items-center justify-content-center rounded-circle bg-label-secondary text-secondary" style="width: 32px; height: 32px;">
                  <i class="ti ti-clock fs-6"></i>
                </div>
                <span class="text-muted fw-medium" style="font-size: 0.8rem;">لم يتم التعديل بعد</span>
             @endif
           </div>
           
           <!-- Edit Button -->
           <a href="{{ route('homepage.edit', $section) }}" class="btn luxury-btn-edit px-4 py-2 d-flex align-items-center gap-2">
              <i class="ti ti-edit fs-5"></i>
              <span>تعديل</span>
           </a>
        </div>

      </div>
    </div>
  @endforeach
</div>

@endsection
