<?php

namespace App\DataTables;

use App\Models\Role;
use App\Repositories\Role\RoleRepositoryInterface;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Button;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Html\Editor\Editor;
use Yajra\DataTables\Html\Editor\Fields;
use Yajra\DataTables\Services\DataTable;

class RoleDataTable extends DataTable
{
    public function __construct(protected RoleRepositoryInterface $repository)
    {
        // 
    }

    /**
     * Build the DataTable class.
     *
     * @param QueryBuilder<Role> $query Results from query() method.
     */
    public function dataTable(QueryBuilder $query): EloquentDataTable
    {
        return (new EloquentDataTable($query))
            ->addColumn('checkbox', function (Role $role) {
                return '<input type="checkbox"
                    class="crud-checkbox"
                    value="' . $role->id . '">';
            })

            ->addColumn('status', function (Role $role) {
                $html = null;

                if ($role->deleted_at) {
                    $html = ' <span class="badge badge-danger"> Trashed </span> ';
                } elseif ($role->status) {
                    $html = ' <span class="badge badge-success"> Active </span> ';
                } else {
                    $html = ' <span class="badge badge-warning"> Inactive </span> ';
                }
                return $html;
            })
            ->addColumn('permissions', function (Role $role) {
                return $role->permissions_count;
            })
            ->addColumn('users', function (Role $role) {
                return $role->users_count;
            })
            ->editColumn('note', function (Role $role) {
                return $role->note;
            })

            ->editColumn('created_at', function (Role $role) {
                return $role->created_at?->format('d M Y');
            })

            ->addColumn('action', function (Role $role) {
                return view('roles.partials.actions', [
                    'role' => $role,
                    'trashed' => request()->filled('trashed'),
                ])->render();
            })
            ->rawColumns([
                'checkbox',
                'permissions',
                'users',
                'note',
                'status',
                'action'
            ])
            ->setRowId('id');
    }

    /**
     * Get the query source of dataTable.
     *
     * @return QueryBuilder<Role>
     */
    public function query(): QueryBuilder
    {
        return $this->repository->datatableQuery();
    }

    /**
     * Optional method if you want to use the html builder.
     */
    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->setTableId('roles-table')
            ->columns($this->getColumns())
            ->minifiedAjax()
            ->orderBy(1)
            ->selectStyleSingle()
            ->buttons([
                Button::make('excel'),
                Button::make('csv'),
                Button::make('pdf'),
                Button::make('print'),
                Button::make('reset'),
                Button::make('reload')
            ]);
    }

    /**
     * Get the dataTable columns definition.
     */
    public function getColumns(): array
    {
        return [

            Column::computed('checkbox')
                ->title('<input type="checkbox" id="select-all">')
                ->exportable(false)
                ->printable(false)
                ->addClass('text-center')
                ->width(30),

            Column::make('id')
                ->title('ID')
                ->addClass('text-center')
                ->width(50),

            Column::make('name'),
            Column::make('permissions')
                ->addClass('text-center'),

            Column::computed('note'),
            Column::computed('status'),
            Column::computed('action'),
        ];
    }

    /**
     * Get the filename for export.
     */
    protected function filename(): string
    {
        return 'Role_' . date('YmdHis');
    }
}