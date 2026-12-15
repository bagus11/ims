<div class="modal fade" id="productMinModal" tabindex="-1" aria-labelledby="productMinModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
    <div class="modal-content low-stock-modal">
      <div class="modal-header">
        <div>
          <h5 class="modal-title" id="productMinModalLabel">Low Stock</h5>
          <span class="text-muted" id="productMinModalSummary"></span>
        </div>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body" id="productMinModalBody"></div>
      <div class="modal-footer">
        <button type="button" class="btn btn-sm btn-secondary" data-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>
<style>
    .low-stock-modal .modal-header { align-items: center; padding: 14px 20px; }
    .low-stock-modal .modal-title { font-size: 14px; font-weight: bold; }
    .low-stock-modal .modal-body { padding: 4px 20px 16px; }
    .low-stock-modal .modal-footer { padding: 10px 20px; }
    .low-stock-modal .modal-footer .btn { font-size: 10px; }
    .low-stock-group { margin-top: 14px; }
    .low-stock-location {
        padding: 6px 0;
        font-size: 11px;
        font-weight: 600;
        border-bottom: 2px solid #6B92A4;
    }
    .low-stock-location span { margin-left: 6px; font-weight: normal; color: #6c757d; }
    .low-stock-group thead th {
        border-top: none;
        font-size: 9px;
        font-weight: 600;
        color: #6c757d;
    }
    .low-stock-group td { vertical-align: middle; }
    .low-stock-tag {
        display: inline-block;
        padding: 2px 8px;
        border-radius: 3px;
        font-size: 9px;
        background: #fff3cd;
        color: #856404;
    }
    .low-stock-tag-out { background: #f8d7da; color: #721c24; }
</style>
