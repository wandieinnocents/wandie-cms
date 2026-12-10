/*
 * Admin list pages: select rows and delete them together, and duplicate a record.
 *
 * Works on any list table without per-page markup:
 *  - A row is selectable when it has its own Delete form (a form with _method=DELETE),
 *    so only rows the user may delete (and that are not in use) get a checkbox.
 *    Deleting the selection submits each row's own Delete form, so every page keeps
 *    its own rules: soft delete on lists, permanent delete on inactive/trash pages.
 *  - A copy icon is added after the view icon on rows whose list is in
 *    window.BM_LIST.duplicate (config/duplicable_records.php, filtered by permission).
 */
(function () {
  "use strict";

  var cfg = window.BM_LIST || { duplicate: [], duplicateUrl: "", csrf: "" };

  function deleteFormOf(row) {
    var forms = row.querySelectorAll("form");
    for (var i = 0; i < forms.length; i++) {
      var m = forms[i].querySelector('input[name="_method"]');
      if (m && String(m.value).toUpperCase() === "DELETE") return forms[i];
    }
    return null;
  }

  /* All body rows, including those on other DataTables pages. */
  function rowsOf(table) {
    if (window.jQuery && jQuery.fn.dataTable && jQuery.fn.dataTable.isDataTable(table)) {
      return jQuery(table).DataTable().rows().nodes().toArray();
    }
    return Array.prototype.slice.call(table.tBodies[0] ? table.tBodies[0].rows : []);
  }

  function confirmBox(opts) {
    if (window.Swal) {
      return Swal.fire({
        title: opts.title, text: opts.text, icon: opts.icon || "warning", showCancelButton: true,
        confirmButtonColor: opts.color || "#d33", cancelButtonColor: "#6c757d", confirmButtonText: opts.confirm
      }).then(function (r) { return r.isConfirmed; });
    }
    return Promise.resolve(window.confirm(opts.title + "\n" + opts.text));
  }

  /* ---------- Select and delete ---------- */
  function initBulk(table) {
    var rows = rowsOf(table).filter(function (r) { return deleteFormOf(r); });
    var head = table.tHead && table.tHead.rows[0] && table.tHead.rows[0].cells[0];
    if (!rows.length || !head || table.dataset.bulkReady) return;
    table.dataset.bulkReady = "1";

    var inactive = rows.some(function (r) { return /force|trash|inactive/i.test(deleteFormOf(r).action); });

    rows.forEach(function (row) {
      var cell = row.cells[0];
      if (!cell) return;
      var box = document.createElement("input");
      box.type = "checkbox";
      box.className = "form-check-input bm-row-check me-2";
      box.setAttribute("aria-label", "Select this record");
      cell.insertBefore(box, cell.firstChild);
    });

    var all = document.createElement("input");
    all.type = "checkbox";
    all.className = "form-check-input bm-check-all me-2";
    all.title = "Select all";
    all.setAttribute("aria-label", "Select all records");
    head.insertBefore(all, head.firstChild);
    // Keep a click on the box from sorting the column.
    all.addEventListener("click", function (e) { e.stopPropagation(); });

    var bar = document.createElement("div");
    bar.className = "bm-bulk-bar alert alert-secondary d-none align-items-center justify-content-between flex-wrap gap-2 py-2 mb-2";
    bar.innerHTML = '<span><strong class="bm-bulk-count">0</strong> selected</span>' +
      '<span class="d-flex gap-2">' +
      '<button type="button" class="btn btn-sm btn-light bm-bulk-clear">Clear</button>' +
      '<button type="button" class="btn btn-sm btn-danger bm-bulk-delete">' + (inactive ? "Delete permanently" : "Delete selected") + "</button></span>";
    var anchor = table.closest(".dataTables_wrapper") || table.closest(".table-responsive") || table;
    anchor.parentNode.insertBefore(bar, anchor);

    function checked() { return rows.filter(function (r) { var b = r.querySelector(".bm-row-check"); return b && b.checked; }); }
    function sync() {
      var n = checked().length;
      all.checked = n > 0 && n === rows.length;
      all.indeterminate = n > 0 && n < rows.length;
      bar.classList.toggle("d-none", n === 0);
      bar.classList.toggle("d-flex", n > 0);
      bar.querySelector(".bm-bulk-count").textContent = n;
    }
    all.addEventListener("change", function () {
      rows.forEach(function (r) { var b = r.querySelector(".bm-row-check"); if (b) b.checked = all.checked; });
      sync();
    });
    rows.forEach(function (r) { r.querySelector(".bm-row-check").addEventListener("change", sync); });
    bar.querySelector(".bm-bulk-clear").addEventListener("click", function () { all.checked = false; all.dispatchEvent(new Event("change")); });

    bar.querySelector(".bm-bulk-delete").addEventListener("click", function () {
      var picked = checked();
      if (!picked.length) return;
      confirmBox({
        title: (inactive ? "Permanently delete " : "Delete ") + picked.length + " record" + (picked.length > 1 ? "s" : "") + "?",
        text: inactive ? "This cannot be undone." : "They will be moved to the inactive list, where they can be restored.",
        confirm: "Yes, delete"
      }).then(function (ok) {
        if (!ok) return;
        var btn = bar.querySelector(".bm-bulk-delete");
        btn.disabled = true;
        btn.textContent = "Deleting…";
        var failed = 0;
        // One at a time, through each row's own Delete form.
        picked.reduce(function (chain, row) {
          return chain.then(function () {
            var form = deleteFormOf(row);
            return fetch(form.action, { method: "POST", body: new FormData(form), credentials: "same-origin", redirect: "manual", headers: { "Accept": "text/html" } })
              .then(function (res) { if (!(res.type === "opaqueredirect" || res.ok)) failed++; })
              .catch(function () { failed++; });
          });
        }, Promise.resolve()).then(function () {
          var done = picked.length - failed;
          var msg = done + " record" + (done === 1 ? "" : "s") + " deleted." + (failed ? " " + failed + " could not be deleted." : "");
          var reload = function () { window.location.reload(); };
          if (window.Swal) Swal.fire({ icon: failed ? "warning" : "success", title: msg, timer: failed ? undefined : 1400, showConfirmButton: !!failed }).then(reload);
          else { alert(msg); reload(); }
        });
      });
    });
  }

  /* ---------- Duplicate ---------- */
  function recordOf(row) {
    var links = row.querySelectorAll('a[href*="/edit"]');
    for (var i = 0; i < links.length; i++) {
      var m = new URL(links[i].href, location.href).pathname.match(/^\/admin\/([a-z_]+)\/(\d+)\/edit\/?$/);
      if (m) return { resource: m[1], id: m[2] };
    }
    var form = deleteFormOf(row);
    if (form) {
      var f = new URL(form.action, location.href).pathname.match(/^\/admin\/([a-z_]+)\/(\d+)\/?$/);
      if (f) return { resource: f[1], id: f[2] };
    }
    return null;
  }

  function initDuplicate(table) {
    if (!cfg.duplicate || !cfg.duplicate.length) return;
    rowsOf(table).forEach(function (row) {
      if (row.querySelector('[data-feather="copy"], svg.feather-copy, .bm-duplicate')) return; // the page has its own
      var rec = recordOf(row);
      if (!rec || cfg.duplicate.indexOf(rec.resource) === -1) return;

      var form = document.createElement("form");
      form.method = "POST";
      form.action = cfg.duplicateUrl.replace("__RESOURCE__", rec.resource).replace("__ID__", rec.id);
      form.className = "bm-duplicate d-inline";
      form.innerHTML = '<input type="hidden" name="_token" value="' + cfg.csrf + '">' +
        '<button type="submit" class="btn btn-secondary btn-icon me-2 mb-2 mb-md-0" title="Duplicate" aria-label="Duplicate">' +
        '<i class="btn-icon-prepend" data-feather="copy"></i></button>';
      form.addEventListener("submit", function (e) {
        e.preventDefault();
        confirmBox({ title: "Duplicate this record?", text: "A copy will be created and opened so you can edit it.", icon: "info", color: "#0d6efd", confirm: "Yes, duplicate it" })
          .then(function (ok) { if (ok) form.submit(); });
      });

      // Right after the view (eye) button; else before the edit button; else first in the actions.
      var eye = row.querySelector('[data-feather="eye"], svg.feather-eye');
      var edit = row.querySelector('[data-feather="edit"], svg.feather-edit');
      var after = eye ? (eye.closest("a") || eye.closest("button")) : null;
      if (after && after.parentElement && after.parentElement.tagName === "A") after = after.parentElement;
      if (after) { after.insertAdjacentElement("afterend", form); return; }
      var before = edit ? (edit.closest("a") || edit.closest("button")) : null;
      if (before) { before.insertAdjacentElement("beforebegin", form); return; }
      var del = deleteFormOf(row);
      if (del) del.insertAdjacentElement("beforebegin", form);
    });
  }

  function init() {
    document.querySelectorAll(".page-content table").forEach(function (table) {
      if (!table.tBodies[0] || table.closest(".modal")) return;
      // Any list table not already in a scroll box gets one, so it scrolls sideways on small screens.
      if (!table.closest(".table-responsive")) {
        var outer = table.closest(".dataTables_wrapper") || table;
        var box = document.createElement("div");
        box.className = "table-responsive";
        outer.parentNode.insertBefore(box, outer);
        box.appendChild(outer);
      }
      initDuplicate(table);
      initBulk(table);
    });
    if (window.feather) feather.replace();
  }

  if (window.jQuery) jQuery(function () { setTimeout(init, 0); });
  else document.addEventListener("DOMContentLoaded", init);
})();
