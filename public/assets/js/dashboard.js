/* global jQuery, $, CSRF */
(function ($) {
    'use strict';

    function getCsrf() {
        var name = CSRF?.tokenName || 'csrf_test_name';
        var hash = $('meta[name="csrf-hash"]').attr('content') || $('input[name="' + name + '"]').val() || '';
        return { name: name, hash: hash };
    }

    function clearErrors($form) {
        $form.find('.bd-field-error').remove();
        $form.find('.is-invalid').removeClass('is-invalid');
    }

    function renderErrors($form, errors) {
        clearErrors($form);
        Object.keys(errors).forEach(function (field) {
            var $input = $form.find('[name="' + field + '"]');
            if ($input.length) {
                $input.addClass('is-invalid');
                $input.after('<div class="bd-field-error">' + errors[field] + '</div>');
            }
        });
    }

    function ensureMetaCsrf(hash) {
        if (!hash) return;
        if ($('meta[name="csrf-hash"]').length === 0) {
            $('head').append('<meta name="csrf-hash" content="' + hash + '">');
        } else {
            $('meta[name="csrf-hash"]').attr('content', hash);
        }
    }

    function resolveActionUrl(owner, repo, workflow) {
        if (!workflow) workflow = '';
        if (/^https?:\/\//i.test(workflow)) {
            return workflow;
        }
        return 'https://github.com/' + owner + '/' + repo + '/actions/workflows/' + workflow.replace(/^\/+/, '');
    }

    function badgeRowHtml(project, category, badge) {
        var owner = project.github_owner, repo = project.github_repo;
        var action = resolveActionUrl(owner, repo, badge.workflow_file);
        var img = action + '/badge.svg';
        return ''
            + '<div class="bd-badge-row" data-badge-id="' + badge.id + '" style="display:none">'
            +   '<a href="' + action + '" target="_blank" rel="noopener">'
            +     '<img src="' + img + '" alt="' + escapeHtml(badge.label) + '" loading="lazy">'
            +   '</a>'
            +   '<div class="flex-grow-1">'
            +     '<div class="fw-semibold">' + escapeHtml(badge.label) + '</div>'
            +     '<div class="text-muted small"><code>' + escapeHtml(badge.workflow_file) + '</code></div>'
            +   '</div>'
            +   '<a class="btn btn-link btn-sm" href="/badges/' + badge.id + '">'
            +     '<i class="bi bi-pencil"></i>'
            +   '</a>'
            +   '<form action="/badges/' + badge.id + '/delete" method="post" class="d-inline" '
            +       'data-async data-action="delete-badge" '
            +       'data-target="[data-badge-id=\'' + badge.id + '\']">'
            +     '<input type="hidden" name="_method" value="delete">'
            +     '<input type="hidden" name="' + getCsrf().name + '" value="' + getCsrf().hash + '">'
            +     '<button type="submit" class="btn btn-link btn-sm text-danger" '
            +             'onclick="return confirm(\'Delete this badge?\')">'
            +       '<i class="bi bi-trash"></i>'
            +     '</button>'
            +   '</form>'
            + '</div>';
    }

    function categoryBlockHtml(project, category) {
        return ''
            + '<div class="bd-cat" data-category-id="' + category.id + '" style="display:none">'
            +   '<div class="d-flex justify-content-between align-items-center">'
            +     '<h3 class="h6 mb-0">' + escapeHtml(category.name) + '</h3>'
            +     '<div class="d-flex gap-2">'
            +       '<button type="button" class="btn btn-outline-primary btn-sm bd-add-toggle" '
            +               'data-form="#add-badge-' + category.id + '-form">'
            +         '<i class="bi bi-plus-lg"></i> Add badge'
            +       '</button>'
            +       '<a class="btn btn-outline-secondary btn-sm" href="/categories/' + category.id + '">'
            +         '<i class="bi bi-pencil"></i>'
            +       '</a>'
            +       '<form action="/categories/' + category.id + '/delete" method="post" class="d-inline" '
            +             'data-async data-action="delete-category" '
            +             'data-target="[data-category-id=\'' + category.id + '\']">'
            +         '<input type="hidden" name="_method" value="delete">'
            +         '<input type="hidden" name="' + getCsrf().name + '" value="' + getCsrf().hash + '">'
            +         '<button type="submit" class="btn btn-outline-danger btn-sm" '
            +                 'onclick="return confirm(\'Delete this category and all its badges?\')">'
            +           '<i class="bi bi-trash"></i>'
            +         '</button>'
            +       '</form>'
            +     '</div>'
            +   '</div>'
            +   '<form id="add-badge-' + category.id + '-form" class="bd-add-form" data-async '
            +         'data-action="create-badge" data-target="#badge-list-' + category.id + '" '
            +         'action="/categories/' + category.id + '/badges" method="post">'
            +     '<input type="hidden" name="' + getCsrf().name + '" value="' + getCsrf().hash + '">'
            +   '</form>'
            +   '<div id="badge-list-' + category.id + '" class="mt-2"></div>'
            + '</div>';
    }

    function projectCardHtml(project) {
        return ''
            + '<div class="bd-card" data-project-id="' + project.id + '" style="display:none">'
            +   '<div class="bd-card-header">'
            +     '<div>'
            +       '<h2>' + escapeHtml(project.name) + '</h2>'
            +       '<div class="text-muted small">'
            +         '<a href="https://github.com/' + project.github_owner + '/' + project.github_repo + '" target="_blank" rel="noopener">'
            +           escapeHtml(project.github_owner) + '/' + escapeHtml(project.github_repo)
            +         '</a>'
            +       '</div>'
            +     '</div>'
            +     '<div class="d-flex gap-2">'
            +       '<button type="button" class="btn btn-outline-primary btn-sm bd-add-toggle" '
            +               'data-form="#add-cat-' + project.id + '-form">'
            +         '<i class="bi bi-plus-lg"></i> Add category'
            +       '</button>'
            +       '<a class="btn btn-outline-secondary btn-sm" href="/projects/' + project.id + '">'
            +         '<i class="bi bi-pencil"></i>'
            +       '</a>'
            +       '<form action="/projects/' + project.id + '/delete" method="post" class="d-inline" '
            +             'data-async data-action="delete-project" '
            +             'data-target="[data-project-id=\'' + project.id + '\']">'
            +         '<input type="hidden" name="_method" value="delete">'
            +         '<input type="hidden" name="' + getCsrf().name + '" value="' + getCsrf().hash + '">'
            +         '<button type="submit" class="btn btn-outline-danger btn-sm" '
            +                 'onclick="return confirm(\'Delete this project and all its categories / badges?\')">'
            +           '<i class="bi bi-trash"></i>'
            +         '</button>'
            +       '</form>'
            +     '</div>'
            +   '</div>'
            +   '<div class="card-body">'
            +     '<form id="add-cat-' + project.id + '-form" class="bd-add-form" data-async '
            +           'data-action="create-category" data-target="#cat-list-' + project.id + '" '
            +           'action="/projects/' + project.id + '/categories" method="post">'
            +       '<input type="hidden" name="' + getCsrf().name + '" value="' + getCsrf().hash + '">'
            +     '</form>'
            +     '<div id="cat-list-' + project.id + '"></div>'
            +   '</div>'
            + '</div>';
    }

    function escapeHtml(s) {
        if (s === null || s === undefined) return '';
        return String(s)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#39;');
    }

    function applyAction($, $form, data) {
        var action = $form.data('action');
        if (!action) return;
        if (action === 'create-project' && data.project) {
            $(projectCardHtml(data.project)).appendTo('#project-list').slideDown(220);
            $('#project-list .bd-empty').first().remove();
        } else if (action === 'create-category' && data.category) {
            var $target = $($form.data('target'));
            var project = $form.data('project') || $target.data('project') || {};
            $(categoryBlockHtml(project, data.category)).appendTo($target).slideDown(220);
            $target.find('.bd-empty').first().remove();
        } else if (action === 'create-badge' && data.badge) {
            var $t = $($form.data('target'));
            var project = $form.data('project') || $t.data('project') || {};
            var category = $form.data('category') || $t.data('category') || {};
            $(badgeRowHtml(project, category, data.badge)).appendTo($t).slideDown(220);
            $t.find('.bd-empty').first().remove();
        }
    }

    $(document).ready(function () {
        // Toggle inline "add" forms.
        $(document).on('click', '.bd-add-toggle', function (e) {
            e.preventDefault();
            var sel = $(this).data('form');
            if (!sel) return;
            var $form = $(sel);
            if ($form.length === 0) return;
            $form.toggleClass('is-open');
            if ($form.hasClass('is-open')) {
                $form.find('input,textarea,select').first().trigger('focus');
            }
        });

        // Delegated async submit handler.
        $(document).on('submit', 'form[data-async]', function (e) {
            e.preventDefault();
            var $form = $(this);
            var url   = $form.attr('action') || window.location.href;
            var data  = $form.serializeArray();
            var csrf  = getCsrf();
            data.push({ name: csrf.name, value: csrf.hash });
            var method = ($form.find('input[name="_method"]').val() || $form.attr('method') || 'post').toLowerCase();

            $form.find('button[type="submit"]').prop('disabled', true);

            $.ajax({
                url: url,
                type: method === 'get' ? 'GET' : 'POST',
                data: $.param(data),
                dataType: 'json',
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            }).done(function (resp) {
                if (resp && resp.errors) {
                    renderErrors($form, resp.errors);
                    return;
                }
                if (resp && resp.status === 'ok') {
                    var action = $form.data('action');
                    if (action && action.indexOf('delete') === 0) {
                        var $target = $form.data('target') ? $($form.data('target')) : $form.closest('[data-' + action.replace('delete-', '') + '-id]');
                        if ($target.length === 0) {
                            $target = $form.closest('.bd-card, .bd-cat, .bd-badge-row, [data-project-id], [data-category-id], [data-badge-id]');
                        }
                        $target.fadeOut(180, function () { $(this).remove(); });
                    } else if (action && action.indexOf('save-') === 0) {
                        // Edit-form submission: jump back to the parent index page
                        // so the user sees the updated row in context.
                        var redirect = $form.data('redirect');
                        if (redirect) {
                            window.location.href = redirect;
                        } else {
                            var cat = (resp.badge && resp.badge.category_id)
                                || (resp.category && resp.category.project_id)
                                || (resp.project && resp.project.id);
                            if (action === 'save-badge' && resp.badge) {
                                window.location.href = '/categories/' + resp.badge.category_id + '/badges';
                            } else if (action === 'save-category' && resp.category) {
                                window.location.href = '/projects/' + resp.category.project_id;
                            } else if (action === 'save-project' && resp.project) {
                                window.location.href = '/';
                            } else {
                                window.location.href = '/';
                            }
                        }
                    } else {
                        applyAction($, $form, resp);
                        $form[0].reset();
                        $form.removeClass('is-open');
                    }
                    if (resp && resp._token) {
                        ensureMetaCsrf(resp._token);
                    }
                } else {
                    renderErrors($form, { _form: (resp && resp.message) || 'Unexpected error.' });
                }
            }).fail(function (xhr) {
                var msg = 'Request failed.';
                try {
                    var body = xhr.responseJSON || JSON.parse(xhr.responseText);
                    if (body && body.errors) {
                        renderErrors($form, body.errors);
                        return;
                    }
                    if (body && body.message) {
                        msg = body.message;
                    }
                } catch (_e) { /* ignore */ }
                renderErrors($form, { _form: msg });
            }).always(function () {
                $form.find('button[type="submit"]').prop('disabled', false);
            });
        });
    });
})(jQuery);
