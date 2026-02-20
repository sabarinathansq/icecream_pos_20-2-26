</div>
</div>


<!-- <footer class="footer">
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-6">
                <?= date('Y'); ?> POS System. All rights reserved.
            </div>
            <div class="col-sm-6">
                <div class="text-sm-end d-none d-sm-block">
                    Crafted with <i class="mdi mdi-heart text-danger"></i> by Themesdesign
                </div>
            </div>
        </div>
    </div>
</footer> -->


</div>
</div>

<!-- ================================ MODALS HTML ================================= -->
<!-- Modal box Start Md-->
<div id="modal_md" class="modal fade custom-content" data-backdrop="static" data-keyboard="false" role="dialog">
    <div class="modal-dialog modal-md">
        <!-- Modal content-->
        <div class="modal-content">
            <div class="modal-header bg-primary">
                <h4 id="myModalLabel" class="modal-title m-0 text-white text-uppercase"></h4>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body"></div>
        </div>
    </div>
</div>
<!-- Modal Box End Md-->
<!-- ================================ MODALS HTML ================================ -->



<!-- jquery.vectormap map -->
<script src="<?= base_url() ?>/assets/libs/admin-resources/jquery.vectormap/jquery-jvectormap-1.2.2.min.js"></script>
<script
    src="<?= base_url() ?>/assets/libs/admin-resources/jquery.vectormap/maps/jquery-jvectormap-us-merc-en.js"></script>
<!-- App js -->
<script src="<?= base_url() ?>/assets/js/app.js"></script>
<script src="<?= base_url() ?>/assets/js/script.js"></script>


<!-- =============================DATATABLE============================= -->
<script>
    function dataTable1(tableId, pageLength = 10, lengthChange = true, searching = true, sorting = true) {
        if ($.fn.DataTable.isDataTable("#" + tableId)) {
            $('#' + tableId).DataTable().clear().destroy();
        }

        var dt = $("#" + tableId).DataTable({
            pageLength: pageLength,
            searching: searching,
            lengthChange: lengthChange,
            sorting: sorting,
            responsive: true,
        });

        dt.buttons().container().appendTo("#" + tableId + "_wrapper .col-md-6:eq(0)");
    }

    function dataTable2(tableId, pageLength = 10, lengthChange = true, searching = true, ordering = true) {
        if ($.fn.DataTable.isDataTable("#" + tableId)) {
            $('#' + tableId).DataTable().clear().destroy();
        }

        // 1. Define the custom CSS rules for layout, sizing, and alignment.
        const customCss = `
        /* --- GLOBAL & DESKTOP ALIGNMENT FIXES --- */
        #${tableId}_wrapper .row.mb-2 > div {
            display: flex;
            align-items: center; 
        }
        #${tableId}_wrapper .col-md-6:first-child {
            justify-content: flex-start; 
        }
        #${tableId}_wrapper .col-md-6:last-child {
            justify-content: flex-end; 
        }
        
        /* Font and size consistency for all controls */
        #${tableId}_wrapper .dataTables_length,
        #${tableId}_wrapper .dataTables_length select,
        #${tableId}_wrapper .dt-buttons .btn,
        #${tableId}_wrapper .dataTables_filter input,
        #${tableId}_wrapper .dataTables_paginate .pagination .page-link {
            font-size: 0.8rem !important; 
        }
        
        /*  Hide "Show" and "entries" text  */
        #${tableId}_wrapper .dataTables_length label {
            font-size: 0; 
            margin-bottom: 0;
            display: flex;
            align-items: center;
        }

        /* Length control styling */
        #${tableId}_wrapper .dataTables_length {
            padding-top: 5px; 
            width: auto !important;
            margin-right: 10px; 
            display: flex; 
            align-items: center; 
        }
        
        /* Select input height, alignment, and DROPDOWN ARROW */
        #${tableId}_wrapper .dataTables_length select {
            font-size: 0.8rem !important; 
            height: calc(1.5em + .5rem + 2px) !important; 
            padding: 0.25rem 0.5rem !important;
            vertical-align: middle; 
            margin: 0 0px; 
            min-width: 50px; 
            transform: translateY(-2px); 
            
            /* Add Dropdown Arrow Appearance */
            -webkit-appearance: none;
            -moz-appearance: none;
            appearance: none;
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16'%3e%3cpath fill='none' stroke='%23343a40' stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M2 5l6 6 6-6'/%3e%3c/svg%3e");
            background-repeat: no-repeat;
            background-position: right 0.35rem center;
            background-size: 0.6rem 0.6rem;
            padding-right: 1.5rem !important; 
        }

        /* Button styling and alignment */
        #${tableId}_wrapper .dt-buttons {
            margin-bottom: 0;
            padding-top: 0;
            position: relative; 
            display: flex;
            align-items: center; 
            margin-top: 0 !important;
        }
        #${tableId}_wrapper .dt-buttons .btn-export {
            background-color: #fff !important; 
            color: #333 !important; 
            border: 1px solid #ccc !important; 
            padding: 0.2rem 0.75rem !important; 
            font-weight: 600;
            margin-top: 0 !important;
            height: calc(1.5em + .5rem + 2px); 
            transform: translateY(-2px); 
        }

        /* DROPDOWN ALIGNMENT  */
        #${tableId}_wrapper .dt-button-collection {
            position: relative;
        }
        #${tableId}_wrapper .dt-buttons .dropdown-menu {
            right: 0 !important;      
            left: auto !important;     
            margin-top: 0 !important;  
            top: 100% !important; 
            transform: translateY(5px) !important; 
            z-index: 1050; 
        }
        
        /* Search input styling */
        #${tableId}_wrapper .dataTables_filter {
            text-align: right !important;
            flex-grow: 1; 
            width: 70%; 
        }
        #${tableId}_wrapper .dataTables_filter input {
            padding: 0.25rem 0.5rem !important; 
            height: calc(1.5em + .5rem + 2px) !important; 
            width: 100% !important; 
            margin-left: 0px;
        }

        /* --- PAGINATION STYLING  --- */
        #${tableId}_wrapper .dataTables_paginate .pagination {
            margin: 0;
            justify-content: flex-end; 
        }
        #${tableId}_wrapper .dataTables_paginate .pagination .page-item {
            display: inline-block; 
        }
        #${tableId}_wrapper .dataTables_paginate .pagination .page-link {
            padding: 0.25rem 0.5rem; 
            height: calc(1.5em + .5rem + 2px); 
            line-height: 1.5;
            min-width: 30px; 
            text-align: center;
        }


        /* --- MOBILE (SM/XS) LAYOUT: NO SCROLL --- */
        @media (max-width: 767.98px) {
            
            
            #${tableId}_wrapper table {
                 width: 100% !important;
            }
            
            /* Order the elements: Length/Buttons (1), Search (2) */
            #${tableId}_wrapper .row.mb-2 .col-sm-12:first-child {
                order: 1; 
            }
            #${tableId}_wrapper .row.mb-2 .col-sm-12:last-child {
                order: 2; 
                margin-top: 10px;
            }

            /* Center the Length/Buttons row */
            #${tableId}_wrapper .row.mb-2 .col-sm-12 {
                display: flex;
                align-items: center;
                justify-content: center; 
            }

            /* Search bar alignment and sizing */
            #${tableId}_wrapper .dataTables_filter {
                text-align: center !important; 
                width: 100% !important;
            }
            #${tableId}_wrapper .dataTables_filter label {
                display: flex;
                justify-content: center;
                align-items: center;
                width: 100%;
            }
            #${tableId}_wrapper .dataTables_filter input {
                width: 90% !important; 
            }

            /* Dropdown alignment reset for centered controls in mobile */
            #${tableId}_wrapper .dt-buttons .dropdown-menu {
                right: auto !important;
                left: 50% !important; 
                transform: translate(-50%, 5px) !important; 
            }
            
            /* CRITICAL MOBILE PAGINATION FIX: CENTER PAGINATION */
            #${tableId}_wrapper .row.mt-2 .col-sm-12:last-child {
                display: flex;
                justify-content: center; 
                margin-top: 10px;
                margin-bottom: 10px;
            }
            #${tableId}_wrapper .dataTables_paginate .pagination {
                justify-content: center; 
            }
        }
    `;

        // 2. Inject the CSS into the document head
        if (!$('#' + tableId + '-custom-dt-style').length) {
            $('<style>')
                .attr('id', tableId + '-custom-dt-style')
                .prop('type', 'text/css')
                .html(customCss)
                .appendTo('head');
        }

        // 3. Initialize DataTables 
        var dt = $("#" + tableId).DataTable({
            pageLength: pageLength,
            searching: searching,
            lengthChange: lengthChange,
            ordering: ordering,
            order: [[0, "desc"]],
            responsive: true,

            // DOM: Paging ('p') is in the last column of the bottom row
            dom: "<'row mb-2'<'col-sm-12 col-md-6'lB><'col-sm-12 col-md-6'f>>" +
                "<'row'<'col-sm-12'tr>>" +
                "<'row mt-2'<'col-sm-12 col-md-5'i><'col-sm-12 col-md-7'p>>",

            buttons: [
                {
                    extend: 'collection',
                    text: '<i class="bi bi-box-arrow-in-right"></i> EXPORT',
                    className: 'btn btn-sm btn-export',
                    buttons: [
                        { extend: 'copy', text: 'Copy' },
                        { extend: 'csv', text: 'CSV' },
                        { extend: 'excel', text: 'Excel' },
                        { extend: 'pdf', text: 'PDF' },
                        { extend: 'print', text: 'Print' }
                    ]
                }
            ],
            pagingType: "simple_numbers",
            language: {
                paginate: { previous: "&laquo;", next: "&raquo;" },
                search: "",
                searchPlaceholder: "Search..."
            }
        });

        // 4. Final Layout Styling
        $('#' + tableId + '_filter label').addClass('w-50');
        $('#' + tableId + '_filter input').addClass('form-control-sm');

        return dt;
    }</script>


<!-- ================================ MODALS SCRIPT ================================= -->
<script>
    //Modal Md Start
    function showMdModal(url, title) {
        jQuery('#modal_md .modal-body').html('<div style="text-align:center;"><img src="<?= base_url() ?>assets/images/preloader.gif" /></div>');
        jQuery('#modal_md').appendTo("body").modal('show', {
            backdrop: 'static',
            keyboard: true
        });
        $.ajax({
            url: url,
            success: function (response) {
                jQuery('#modal_md .modal-title').html(title);
                jQuery('#modal_md .modal-body').html(response);
            }
        });
    }
    //Modal Md End
</script>
<!-- ================================ MODALS SCRIPT ================================= -->


</body>

</html>