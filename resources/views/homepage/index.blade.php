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
    <div class="d-flex align-items-center gap-3">
      <div class="flex-grow-1">
        <h4 class="mb-1">إدارة محتوى الصفحة الرئيسية</h4>
        <p class="text-muted mb-0">تحكم في عرض وتعديل أقسام الصفحة الرئيسية العامة.</p>
      </div>
      <a href="{{ route('welcome') }}" target="_blank" class="btn btn-outline-primary">
        <i class="ti ti-external-link me-1"></i> معاينة الصفحة
      </a>
    </div>
  </div>
</div>

@if(session('status'))
  <div class="alert alert-success alert-dismissible mb-4" role="alert">
    {{ session('status') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
  </div>
@endif

<div class="row g-4">
  @foreach ($sections as $section)
    <?php
      $meta        = $sectionMeta[$section->section_key] ?? ['icon' => 'ti-layout', 'label' => $section->section_key, 'desc' => ''];
      $visible     = $section->is_visible;
      $cardBorder  = $visible ? 'border-success border-opacity-25' : 'border-secondary border-opacity-25';
      $iconBg      = $visible ? 'rgba(46,139,87,.12)' : 'rgba(108,117,125,.1)';
      $iconColor   = $visible ? 'text-success' : 'text-muted';
      $badgeClass  = $visible ? 'bg-label-success' : 'bg-label-secondary';
      $badgeText   = $visible ? 'مرئي' : 'مخفي';
      $btnClass    = $visible ? 'btn-outline-secondary' : 'btn-outline-success';
      $eyeIcon     = $visible ? 'ti-eye-off' : 'ti-eye';
      $toggleTitle = $visible ? 'إخفاء القسم' : 'إظهار القسم';
    ?>

    <div class="col-12 col-md-6 col-xl-4">
      <div class="card h-100 border {{ $cardBorder }}">
        <div class="card-body d-flex flex-column gap-3 p-4">

          <div class="d-flex align-items-start gap-3">
            <div class="flex-shrink-0 rounded-2 d-flex align-items-center justify-content-center"
                 style="width:44px;height:44px;background:{{ $iconBg }}">
              <i class="ti {{ $meta['icon'] }} fs-4 {{ $iconColor }}"></i>
            </div>
            <div class="flex-grow-1 overflow-hidden">
              <h6 class="mb-1 text-truncate">{{ $meta['label'] }}</h6>
              <small class="text-muted">{{ $meta['desc'] }}</small>
            </div>
            <span class="badge {{ $badgeClass }} flex-shrink-0">{{ $badgeText }}</span>
          </div>

          @if($section->updatedBy)
            <small class="text-muted d-flex align-items-center gap-1">
              <i class="ti ti-user fs-6"></i>
              آخر تعديل: {{ $section->updatedBy->name }}
              <span class="mx-1">·</span>
              {{ $section->updated_at->diffForHumans() }}
            </small>
          @else
            <small class="text-muted">لم يتم التعديل بعد</small>
          @endif

          <div class="d-flex gap-2 mt-auto">
            <a href="{{ route('homepage.edit', $section) }}" class="btn btn-primary btn-sm flex-grow-1">
              <i class="ti ti-edit me-1"></i> تعديل
            </a>
            <form action="{{ route('homepage.toggle', $section) }}" method="POST">
              @csrf
              <button type="submit"
                      class="btn btn-sm {{ $btnClass }}"
                      title="{{ $toggleTitle }}"
                      data-bs-toggle="tooltip">
                <i class="ti {{ $eyeIcon }}"></i>
              </button>
            </form>
          </div>

        </div>
      </div>
    </div>
  @endforeach
</div>

@endsection
