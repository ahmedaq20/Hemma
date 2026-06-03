@extends('layouts.app')

@section('content')
<!-- Page Header -->
<div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between mb-4 gap-3">
  <div>
    <h4 class="fw-bolder text-dark mb-1" style="font-size: 1.4rem; letter-spacing: -0.5px;">إدارة الأدوار والصلاحيات</h4>
    <p class="text-secondary mb-0" style="font-size: 0.95rem;">تحكم في مستويات الوصول وصلاحيات النظام</p>
  </div>
  <div class="d-flex align-items-center gap-2">
    @can('role-create')
    <a href="{{ route('roles.create') }}" class="btn px-4 py-2 d-flex align-items-center gap-2" style="background-color: #447ef2; color: #ffffff !important; border: none !important; border-radius: 6px; font-weight: 600; box-shadow: 0 4px 10px rgba(68, 126, 242, 0.25); letter-spacing: 0.3px;">
      <i class="ti ti-plus fs-5"></i>
      <span>إضافة دور جديد</span>
    </a>
    @endcan
  </div>
</div>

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
  
  .luxury-corp-card::before {
      content: '';
      position: absolute;
      top: 0; bottom: 0; right: 0; width: 4px;
      background: #10b981;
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
      border: 1px solid rgba(255, 255, 255, 0.9);
      box-shadow: inset 0 2px 10px rgba(255,255,255,0.6), 0 4px 12px rgba(0,0,0,0.03);
      transition: all 0.4s cubic-bezier(0.34, 1.56, 0.64, 1);
  }
  
  .luxury-corp-card:hover .luxury-icon-box {
      transform: translateY(-2px) scale(1.05);
      box-shadow: inset 0 2px 10px rgba(255,255,255,0.6), 0 8px 20px rgba(0,0,0,0.06);
  }

  .luxury-btn-edit {
      background: #10b981;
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
  
  .luxury-footer {
      border-top: 1px solid rgba(226, 232, 240, 0.8);
      background: #fcfcfd;
  }
</style>

<div class="row g-4">
  @foreach ($roles as $key => $role)
    <div class="col-12 col-md-6 col-xl-4">
      <div class="luxury-corp-card h-100 d-flex flex-column" style="--card-accent: #3b82f6;">
        <div class="p-4 flex-grow-1">
          <!-- Header -->
          <div class="d-flex align-items-start justify-content-between mb-3">
            <div class="d-flex align-items-center gap-3">
               <!-- <div class="luxury-icon-box" style="--icon-bg: #eff6ff; color: #2563eb;">
                 <i class="ti ti-shield-lock fs-4"></i>
               </div> -->
               <div>
                 <h5 class="mb-0 fw-bold text-dark" style="letter-spacing: -0.2px;">{{ $role->name }}</h5>
                 <span class="text-secondary" style="font-size: 0.85rem;">صلاحيات النظام</span>
               </div>
            </div>
          </div>
          
          <!-- Body -->
          <p class="text-secondary mb-0" style="font-size: 0.9rem; line-height: 1.6;">
            هذا الدور يمتلك مجموعة مخصصة من الصلاحيات للتحكم في خصائص النظام.
          </p>
        </div>
        
        <!-- Footer -->
        <div class="luxury-footer p-3 px-4 d-flex align-items-center justify-content-between mt-auto">
           <!-- View / Delete Info -->
           <div class="d-flex align-items-center gap-2">
             <a class="btn btn-sm btn-icon rounded-circle bg-label-info text-info view-role-btn" 
                href="{{ route('roles.show', $role) }}"
                data-bs-toggle="modal" data-bs-target="#roleModal{{$role->id}}"
                data-toggle="modal" data-target="#roleModal{{$role->id}}"
                data-role="{{ $role }}" title="عرض الصلاحيات">
                <i class="ti ti-eye fs-5"></i>
             </a>
             @can('role-delete')
             <form action="{{ route('roles.destroy', $role->id) }}" method="POST" class="m-0">
                 @csrf
                 @method('DELETE')
                  <button type="submit" class="btn btn-sm btn-icon rounded-circle bg-label-danger text-danger"
                          data-confirm="هل أنت متأكد من رغبتك في حذف هذا الدور؟ لا يمكن التراجع عن هذه العملية." data-confirm-title="تأكيد الحذف" data-confirm-type="danger" data-confirm-btn="نعم، حذف" title="حذف الدور">
                     <i class="ti ti-trash fs-5"></i>
                 </button>
             </form>
             @endcan
           </div>
           
           <!-- Edit Button -->
           @can('role-edit')
           <a href="{{ route('roles.edit',$role->id) }}" class="btn luxury-btn-edit px-4 py-2 d-flex align-items-center gap-2">
              <i class="ti ti-edit fs-5"></i>
              <span>تعديل</span>
           </a>
           @endcan
        </div>
      </div>
      
      <!-- Modal -->
      <div class="modal fade" id="roleModal{{$role->id}}" tabindex="-1" role="dialog" aria-labelledby="roleModalLabel{{$role->id}}" aria-hidden="true">
          <div class="modal-dialog modal-lg" role="document">
              <div class="modal-content">
                  <div class="modal-header">
                      <h5 class="modal-title fw-bold" id="roleModalLabel{{$role->id}}">
                          صلاحيات الدور: {{$role->name}}
                      </h5>
                      <button type="button" class="btn-close" data-bs-dismiss="modal" data-dismiss="modal" aria-label="Close"></button>
                  </div>
                  <div class="modal-body p-4" id="rolePermissions{{$role->id}}">
                      <!-- Content loaded via AJAX -->
                      <div class="d-flex justify-content-center py-4">
                        <div class="spinner-border text-primary" role="status">
                          <span class="visually-hidden">جاري التحميل...</span>
                        </div>
                      </div>
                  </div>
              </div>
          </div>
      </div>

    </div>
  @endforeach
</div>
@endsection

@section('script')
    $(document).ready(function() {
        var translations = @json(__('permission'));
        function translatePermission(permissionName) {
            return translations[permissionName] || permissionName;
        }

        $('.view-role-btn').click(function(event) {
            event.preventDefault();
            var url = $(this).attr('href');
            var role = $(this).data('role');

            var modalBody = $('#rolePermissions' + role.id);
            modalBody.html('<div class="d-flex justify-content-center py-4"><div class="spinner-border text-primary" role="status"></div></div>');

            $.ajax({
                url: url,
                type: 'GET',
                dataType: 'json',
                success: function(response) {
                    modalBody.empty();
                    if(response.rolePermissions && response.rolePermissions.length > 0) {
                        var html = '<div class="d-flex flex-wrap gap-2">';
                        $.each(response.rolePermissions, function(index, permission) {
                            html += '<span class="badge bg-label-primary rounded-pill px-3 py-2" style="font-size: 0.85rem;">' + translatePermission(permission.name) + '</span>';
                        });
                        html += '</div>';
                        modalBody.html(html);
                    } else {
                        modalBody.html('<p class="text-muted mb-0">لا توجد صلاحيات مخصصة لهذا الدور.</p>');
                    }
                },
                error: function(xhr) {
                    modalBody.html('<p class="text-danger">حدث خطأ أثناء تحميل الصلاحيات.</p>');
                }
            });
        });

        // Clear modal content on close
        $('.modal').on('hidden.bs.modal', function () {
            $(this).find('.modal-body').html('<div class="d-flex justify-content-center py-4"><div class="spinner-border text-primary" role="status"></div></div>');
        });
    });
@endsection

