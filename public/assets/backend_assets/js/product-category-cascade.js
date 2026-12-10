/**
 * Product form: Parent Category > Category > Sub Category.
 * Choosing a parent lists only its categories; choosing a category lists only its sub
 * categories. Works with select2 and with the quick-add modals (call addCategory /
 * addSubCategory from their onSuccess so new entries join the lists).
 *
 * initProductCategoryCascade({
 *   parent: '#parent_product_category_id', category: '#product_category_id', sub: '#product_sub_category_id',
 *   categories: [{ id, name, parent }], subCategories: [{ id, name, category }]
 * })
 */
function initProductCategoryCascade(opts) {
    var $parent = $(opts.parent), $category = $(opts.category), $sub = $(opts.sub);
    var categories = opts.categories || [], subs = opts.subCategories || [];

    function fill($select, items, placeholder, keep) {
        var current = keep !== undefined ? String(keep) : String($select.val() || '');
        $select.empty().append(new Option(placeholder, ''));
        items.forEach(function (item) { $select.append(new Option(item.name, item.id, false, String(item.id) === current)); });
        $select.prop('disabled', false);
        $select.trigger('change.select2'); // refresh select2 without firing our own change handlers
    }

    function renderCategories(keep) {
        var parentId = String($parent.val() || '');
        var list = categories.filter(function (c) { return String(c.parent) === parentId; });
        fill($category, list, parentId ? (list.length ? '-- Select --' : '-- No categories in this parent --') : '-- Choose a parent category first --', keep);
        if (!parentId) $category.prop('disabled', true).trigger('change.select2');
        renderSubs();
    }

    function renderSubs(keep) {
        if (!$sub.length) return;
        var categoryId = String($category.val() || '');
        var list = subs.filter(function (s) { return String(s.category) === categoryId; });
        fill($sub, list, categoryId ? (list.length ? '-- None (optional) --' : '-- No sub categories --') : '-- Choose a category first --', keep);
        if (!categoryId) $sub.prop('disabled', true).trigger('change.select2');
    }

    $parent.on('change', function () { renderCategories(''); });
    $category.on('change', function () { renderSubs(''); });

    // First load: keep what the page selected (old input or the saved product).
    renderCategories($category.val() || opts.selectedCategory || '');
    renderSubs($sub.val() || opts.selectedSub || '');

    // A disabled select is not submitted: re-enable just before the form posts.
    $category.closest('form').on('submit', function () { $category.prop('disabled', false); $sub.prop('disabled', false); });

    return {
        addCategory: function (c) {
            categories.push({ id: c.id, name: c.name, parent: c.parent_product_category_id });
            if (c.parent_product_category_id) $parent.val(String(c.parent_product_category_id)).trigger('change.select2');
            renderCategories(c.id);
        },
        addSubCategory: function (s) {
            subs.push({ id: s.id, name: s.name, category: s.product_category_id });
            // Added under another category than the one chosen: switch the form to it.
            if (String(s.product_category_id) !== String($category.val() || '')) {
                var cat = categories.filter(function (c) { return String(c.id) === String(s.product_category_id); })[0];
                if (cat) { $parent.val(String(cat.parent)).trigger('change.select2'); renderCategories(cat.id); }
            }
            renderSubs(s.id);
        },
        currentCategory: function () { return $category.val(); }
    };
}
