<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\CommunityMemberRequest;
use Backpack\CRUD\app\Http\Controllers\CrudController;
use Backpack\CRUD\app\Library\CrudPanel\CrudPanelFacade as CRUD;

/**
 * Class CommunityMemberCrudController
 * @package App\Http\Controllers\Admin
 * @property-read \Backpack\CRUD\app\Library\CrudPanel\CrudPanel $crud
 */
class CommunityMemberCrudController extends CrudController
{
    use \Backpack\CRUD\app\Http\Controllers\Operations\ListOperation;
    //use \Backpack\CRUD\app\Http\Controllers\Operations\CreateOperation;
    use \Backpack\CRUD\app\Http\Controllers\Operations\UpdateOperation;
    use \Backpack\CRUD\app\Http\Controllers\Operations\DeleteOperation;
    use \Backpack\CRUD\app\Http\Controllers\Operations\ShowOperation;

    /**
     * Configure the CrudPanel object. Apply settings to all operations.
     *
     * @return void
     */
    public function setup()
    {
        CRUD::setModel(\App\Models\CommunityMember::class);
        CRUD::setRoute(config('backpack.base.route_prefix') . '/community-member');
        CRUD::setEntityNameStrings('community member', 'community members');
    }

    /**
     * Define what happens when the List operation is loaded.
     *
     * @see  https://backpackforlaravel.com/docs/crud-operation-list-entries
     * @return void
     */
    protected function setupListOperation()
    {
        CRUD::setListView('admin.community-members.list');
        CRUD::removeButtonFromStack('show', 'line');
        $filters = request()->validate([
            'plan' => 'nullable|in:1_month,3_month,6_month,1_year',
            'status' => 'nullable|in:active,upcoming,expired,incomplete',
        ]);

        if (! empty($filters['plan'])) {
            $plans = [
                '1_month' => ['1_month'],
                '3_month' => ['3_month', '3_months'],
                '6_month' => ['6_month', '6_months'],
                '1_year' => ['1_year', '12_months'],
            ];
            CRUD::addClause('whereIn', 'subscription_model', $plans[$filters['plan']]);
        }

        if (! empty($filters['status'])) {
            $today = today()->toDateString();
            CRUD::addClause('where', function ($query) use ($filters, $today) {
                if ($filters['status'] === 'incomplete') {
                    $query->whereNull('subscription_begins')->orWhereNull('subscription_ends');
                    return;
                }

                $query->whereNotNull('subscription_begins')->whereNotNull('subscription_ends');
                if ($filters['status'] === 'expired') {
                    $query->whereDate('subscription_ends', '<', $today);
                } elseif ($filters['status'] === 'upcoming') {
                    $query->whereDate('subscription_begins', '>', $today)
                        ->whereDate('subscription_ends', '>=', $today);
                } else {
                    $query->whereDate('subscription_begins', '<=', $today)
                        ->whereDate('subscription_ends', '>=', $today);
                }
            });
        }

        //CRUD::setFromDb(); // set columns from db columns.
        CRUD::addColumn([
            'name' => 'first_name',
            'label' => 'First Name',
            'type' => 'text',
        ]);
          CRUD::addColumn([
            'name' => 'last_name',
            'label' => 'Last Name',
            'type' => 'text',
        ]);
         CRUD::addColumn([
            'name' => 'email',
            'label' => 'Email',
            'type' => 'text',
        ]);
        CRUD::addColumn([
            'name' => 'subscription_model',
            'label' => 'Subscription Model',
            'type' => 'closure',
            'function' => function($entry) {
                $labels = [
                    '1_month' => 'Monthly',
                    '3_month' => 'Quarterly',
                    '3_months' => 'Quarterly',
                    '6_month' => 'Semi-annually',
                    '6_months' => 'Semi-annually',
                    '1_year' => 'Annually',
                    '12_months' => 'Annually',
                ];
                return $labels[$entry->subscription_model] ?? $entry->subscription_model;
            },
        ]);

         CRUD::addColumn([
            'name' => 'subscription_begins',
            'label' => 'Subscription Begins',
            'type' => 'date',
        ]);
         CRUD::addColumn([
            'name' => 'subscription_ends',
            'label' => 'Subscription Ends',
            'type' => 'date',
        ]);
        CRUD::addColumn([
            'name' => 'subscription_status',
            'label' => 'Status',
            'type' => 'view',
            'view' => 'admin.community-members.status',
            'orderable' => false,
            'searchLogic' => false,
        ]);

        /**
         * Columns can be defined using the fluent syntax:
         * - CRUD::column('price')->type('number');
         */
    }

    /**
     * Define what happens when the Create operation is loaded.
     *
     * @see https://backpackforlaravel.com/docs/crud-operation-create
     * @return void
     */
    protected function setupCreateOperation()

    {
        CRUD::setValidation(CommunityMemberRequest::class);

        CRUD::addField([
            'name' => 'first_name',
            'label' => 'First name',
            'type' => 'text',
            'wrapper' => [
                'class' => 'form-group col-md-6'
            ],
        ]);
        CRUD::addField([
            'name' => 'last_name',
            'label' => 'Last name',
            'type' => 'text',
            'wrapper' => [
                'class' => 'form-group col-md-6'
            ],
        ]);


        CRUD::addField([
            'name' => 'email',
            'label' => 'Email',
            'type' => 'email',
            'wrapper' => [
                'class' => 'form-group col-md-6'
            ],
        ]);
        CRUD::addField([
            'name' => 'phone_number',
            'label' => 'Phone number',
            'type' => 'text',
            'wrapper' => [
                'class' => 'form-group col-md-6'
            ],
        ]);


        CRUD::addField([
            'name' => 'postal_code',
            'label' => 'Postal code',
            'type' => 'text',
            'wrapper' => [
                'class' => 'form-group col-md-2'
            ],
        ]);
        CRUD::addField([
            'name' => 'address',
            'label' => 'Address',
            'type' => 'text',
            'wrapper' => [
                'class' => 'form-group col-md-4'
            ],
        ]);
        CRUD::addField([
            'name' => 'house_number',
            'label' => 'House number',
            'type' => 'text',
            'wrapper' => [
                'class' => 'form-group col-md-2'
            ],
        ]);
        CRUD::addField([
            'name' => 'city',
            'label' => 'City',
            'type' => 'text',
            'wrapper' => [
                'class' => 'form-group col-md-2'
            ],
        ]);
        CRUD::addField([
            'name' => 'country',
            'label' => 'Country of Origin',
            'type' => 'text',
            'wrapper' => [
                'class' => 'form-group col-md-2'
            ],
        ]);
          CRUD::addField([
                'name' => 'gender',
                'label' => 'Gender',
                'type' => 'text',
                'wrapper' => [
                    'class' => 'form-group col-md-6'
                ],
            ]);
            CRUD::addField([
                'name' => 'date_of_birth',
                'label' => 'Date of birth',
                'type' => 'date',
                'wrapper' => [
                    'class' => 'form-group col-md-6'
                ],
            ]);
            CRUD::addField([
                    'name' => 'subscription_model',
                    'label' => 'Subscription model',
                    'type' => 'select_from_array',
                    'options' => [
                        '1_month' => 'Monthly',
                        '3_month' => '3 Months',
                        '6_month' => '6 Months',
                        '1_year' => 'Yearly',
                    ],
                    'allows_null' => true,
                    'default' => '1_month',
                    'wrapper' => [
                        'class' => 'form-group col-md-12'
                    ],
                ]);
            CRUD::addField([
                'name' => 'subscription_begins',
                'label' => 'Subscription begins',
                'type' => 'date',
                'wrapper' => [
                    'class' => 'form-group col-md-6'
                ],
            ]);
            CRUD::addField([
                'name' => 'subscription_ends',
                'label' => 'Subscription end',
                'type' => 'date',
                'wrapper' => [
                    'class' => 'form-group col-md-6'
                ],
            ]);
    }

    /**
     * Define what happens when the Update operation is loaded.
     *
     * @see https://backpackforlaravel.com/docs/crud-operation-update
     * @return void
     */
    protected function setupUpdateOperation()
    {
        $this->setupCreateOperation();
        CRUD::setEditView('admin.community-members.edit');

        // Make fields read-only during update
        $readOnlyFields = [
            'first_name',
            'last_name',
            'email',
            'phone_number',
            'postal_code',
            'address',
            'house_number',
            'city',
            'country',
            'gender',
            'date_of_birth',
            'subscription_model'
        ];

        foreach ($readOnlyFields as $field) {
            CRUD::modifyField($field, [
                'attributes' => [
                    'readonly' => 'readonly',
                    'disabled' => 'disabled'
                ]
            ]);
        }
    }
}
