// Backend admin small JS
(function(){
  'use strict';
  document.addEventListener('DOMContentLoaded', function(){
    var sidebar = document.querySelector('.app-sidebar');
    var toggle = document.getElementById('sidebarToggle');
    var sidebarCollapseBtn = document.querySelector('[data-bs-toggle="collapse"][data-bs-target="#sidebarMenu"]');

    function setSidebarState(open){
      if(!sidebar) return;
      if(open) sidebar.classList.add('open');
      else sidebar.classList.remove('open');
    }

    if(toggle){
      toggle.addEventListener('click', function(){
        setSidebarState(!sidebar.classList.contains('open'));
      });
    }

    if(sidebarCollapseBtn){
      sidebarCollapseBtn.addEventListener('click', function(){
        setSidebarState(!sidebar.classList.contains('open'));
      });
    }

    // persist sidebar state in localStorage
    try{
      var saved = localStorage.getItem('admin_sidebar_open');
      if(saved === '1') setSidebarState(true);
    }catch(e){}

    // save on unload
    window.addEventListener('beforeunload', function(){
      try{
        localStorage.setItem('admin_sidebar_open', sidebar && sidebar.classList.contains('open') ? '1' : '0');
      }catch(e){}
    });

    // init select2 if available
    try{
      if (typeof $ !== 'undefined' && $.fn.select2) {
        $('.select2').select2({ width: '100%' });
      }
    }catch(e){}

    // init datatables for simple tables
    try{
      if (typeof $ !== 'undefined' && $.fn.dataTable) {
        $('.datatable').each(function(){
          var opts = {
            responsive: true,
            paging: true,
            searching: true,
            lengthChange: false,
            pageLength: 10,
            order: []
          };
          $(this).DataTable(opts);
        });
      }
    }catch(e){}

    // simple helper to show toastr from JS
    window.adminToastr = {
      success: function(msg, title){ if (window.toastr) toastr.success(msg, title); },
      error: function(msg, title){ if (window.toastr) toastr.error(msg, title); },
      info: function(msg, title){ if (window.toastr) toastr.info(msg, title); },
      warning: function(msg, title){ if (window.toastr) toastr.warning(msg, title); }
    };

    // confirm links using data-confirm already handled by layout; support data-remote for AJAX deletes
    document.addEventListener('click', function (e) {
      var el = e.target.closest('[data-remote="true"]');
      if (!el) return;
      e.preventDefault();

      var method = (el.dataset.method || 'POST').toUpperCase();
      var url = el.getAttribute('href') || el.dataset.url;
      var token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

      if(!url) return;

      fetch(url, {
        method: method,
        headers: {
          'X-CSRF-TOKEN': token,
          'X-Requested-With': 'XMLHttpRequest',
          'Content-Type': 'application/json'
        },
        credentials: 'same-origin'
      }).then(function(res){
        return res.json().catch(function(){ return res.text(); });
      }).then(function(data){
        // attempt to show a message
        if(data && data.message){
          adminToastr.success(data.message);
        } else {
          adminToastr.info('Request completed');
        }
        // optionally reload
        if(el.dataset.reloadOnSuccess === '1'){
          window.location.reload();
        }
      }).catch(function(err){
        adminToastr.error('Request failed');
      });
    });

  });
})();