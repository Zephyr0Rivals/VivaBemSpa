<!doctype html>
<html lang="pt-BR" data-bs-theme="light" data-lte-color-mode="off">
  <!--begin::Head-->
  <head>
    @include('partials.admin.head')
  </head>
  <!--end::Head-->
  <!--begin::Body-->
  <body class="layout-fixed sidebar-expand-lg bg-body-tertiary">
    <!--begin::App Wrapper-->
    <div class="app-wrapper">
      <!--begin::Header-->
      @include('partials.admin.topo')
      <!--end::Header-->
      <!--begin::Sidebar-->
      @include('partials.admin.menu-lateral')
      <!--end::Sidebar-->
      <!--begin::App Main-->
      <div class="app-main">
              <!--begin::App Content Header-->

        <!--end::App Content Header-->
        <!--begin::App Content-->
        <div class="app-content">
          <!--begin::Container-->
          <div class="container-fluid">
            <!--begin::Row-->
            
            <!--end::Row-->
            <!--CONTEUDO DO DASHBOARD-->
             <main>
                @yield('content')
            </main>
            <!-- FIM CONTEUDO DO DASHBOARD -->
          </div>
          <!--end::Container-->
        </div>
        <!--end::App Content-->
      </div>
      <!--end::App Main-->
      <!--begin::Footer-->
      @include('partials.admin.footer')
      <!--end::Footer-->
    </div>
    <!--end::App Wrapper-->
    @include('partials.admin.script')
  </body>
  <!--end::Body-->
</html>
