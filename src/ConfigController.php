<?php

namespace SuperAdmin\Admin\Config;

use SuperAdmin\Admin\Controllers\HasResourceActions;
use SuperAdmin\Admin\Facades\Admin;
use SuperAdmin\Admin\Form;
use SuperAdmin\Admin\Grid;
use SuperAdmin\Admin\Layout\Content;
use SuperAdmin\Admin\Show;

class ConfigController
{
    use HasResourceActions;

    /**
     * Index interface.
     *
     * @return Content
     */
    public function index(Content $content)
    {
        return $content
            ->header('Config')
            ->description('list')
            ->body($this->grid());
    }

    /**
     * Edit interface.
     *
     * @param int     $id
     * @param Content $content
     *
     * @return Content
     */
    public function edit($id, Content $content)
    {
        return $content
            ->header('Config')
            ->description('edit')
            ->body($this->form()->edit($id));
    }

    /**
     * Create interface.
     *
     * @param Content $content
     *
     * @return Content
     */
    public function create(Content $content)
    {
        return $content
            ->header('Config')
            ->description('create')
            ->body($this->form());
    }

    public function show($id, Content $content)
    {
        return $content
            ->header('Config')
            ->description('detail')
            ->body(Admin::show(ConfigModel::findOrFail($id), function (Show $show) {
                $show->id();
                $show->name();
                $show->value();
                $show->description();
                $show->created_at();
                $show->updated_at();
            }));
    }

    public function grid()
    {
        $grid = new Grid(new ConfigModel());

        $grid->id('ID')->sortable();
        $this->addCopyUsageScript();

        $grid->name()->display(function ($name) {
            $usage = e("config('{$name}');");
            $label = e($name);

            return "<a href=\"javascript:void(0);\" class=\"badge bg-primary prevent-tr text-decoration-none config-copy-usage\" role=\"button\" data-usage=\"{$usage}\" title=\"Click to copy: {$usage}\"><i class=\"icon-copy\"></i>&nbsp;{$label}</a>";
        });
        $grid->value();
        $grid->description();

        $grid->created_at();
        $grid->updated_at();

        $grid->filter(function ($filter) {
            $filter->disableIdFilter();
            $filter->like('name');
            $filter->like('value');
        });

        return $grid;
    }

    /**
     * Copy `config('name');` to the clipboard when a name badge is clicked.
     *
     * Works under every super-admin template: it needs neither Bootstrap's
     * popover nor the Tailwind compatibility layer.
     */
    protected function addCopyUsageScript()
    {
        $script = <<<'SCRIPT'
document.querySelectorAll('.config-copy-usage:not([data-copy-bound])').forEach(function (el) {
    el.setAttribute('data-copy-bound', '1');
    el.addEventListener('click', function (e) {
        e.preventDefault();
        e.stopPropagation();

        var text = el.getAttribute('data-usage');
        var notify = function () {
            if (window.admin && admin.toastr) {
                admin.toastr.success('Copied: ' + text);
            }
        };
        var fallback = function () {
            var input = document.createElement('textarea');
            input.value = text;
            input.setAttribute('readonly', '');
            input.style.position = 'fixed';
            input.style.opacity = '0';
            document.body.appendChild(input);
            input.select();
            document.execCommand('copy');
            input.remove();
            notify();
        };

        if (navigator.clipboard && window.isSecureContext) {
            navigator.clipboard.writeText(text).then(notify, fallback);
        } else {
            fallback();
        }
    });
});
SCRIPT;

        Admin::script($script);
    }

    public function form()
    {
        $form = new Form(new ConfigModel());

        $form->display('id', 'ID');
        $form->text('name')->rules('required');
        if (config('admin.extensions.config.valueEmptyStringAllowed', false)) {
            $form->textarea('value');
        } else {
            $form->textarea('value')->rules('required');
        }
        $form->textarea('description');

        $form->display('created_at');
        $form->display('updated_at');

        return $form;
    }
}
