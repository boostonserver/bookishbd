<?php

namespace App\Http\Requests\Admin\Product;

use App\Enums\ProductStatus;
use App\Enums\ProductType;
use App\Enums\PreOrderPaymentRule;
use App\Enums\PreOrderStatus;
use App\Models\Product;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class UpdateProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $preOrderEnabled = $this->boolean('pre_order.enabled');

        $this->merge([
            'sku' => Str::upper(trim((string) $this->input('sku'))),
            'currency' => Str::upper(trim((string) $this->input(
                'currency',
                config('catalog.default_currency', 'BDT')
            ))),
            'track_inventory' => $preOrderEnabled ? false : $this->boolean('track_inventory'),
            'stock_quantity' => $preOrderEnabled ? 0 : $this->input('stock_quantity'),
            'low_stock_threshold' => $preOrderEnabled ? 0 : $this->input('low_stock_threshold'),
            'allow_backorder' => $preOrderEnabled ? false : $this->boolean('allow_backorder'),
            'is_featured' => $this->boolean('is_featured'),
            'pre_order' => array_merge((array) $this->input('pre_order', []), [
                'enabled' => $preOrderEnabled,
                'allow_customer_cancellation' => $this->boolean('pre_order.allow_customer_cancellation'),
                'auto_convert_to_regular' => $this->has('pre_order.auto_convert_to_regular')
                    ? $this->boolean('pre_order.auto_convert_to_regular')
                    : true,
            ]),
            'category_ids' => array_values(array_filter(
                (array) $this->input('category_ids', []),
                fn (mixed $value): bool => is_numeric($value)
            )),
            'remove_image_ids' => array_values(array_filter(
                (array) $this->input('remove_image_ids', []),
                fn (mixed $value): bool => is_numeric($value)
            )),
        ]);
    }

    public function rules(): array
    {
        /** @var Product $product */
        $product = $this->route('product');

        return [
            'version' => ['required', 'integer', 'min:1'],
            'name' => ['required', 'string', 'max:180'],
            'slug' => [
                'nullable',
                'string',
                'max:200',
                Rule::unique('products', 'slug')->ignore($product->getKey()),
            ],
            'sku' => [
                'nullable',
                'string',
                'max:64',
                Rule::unique('products', 'sku')->ignore($product->getKey()),
            ],
            'type' => ['required', Rule::enum(ProductType::class)],
            'status' => ['required', Rule::enum(ProductStatus::class)],
            'currency' => ['required', 'alpha', 'size:3'],
            'price' => ['required', 'numeric', 'min:0', 'max:9999999999999.99'],
            'compare_at_price' => [
                'nullable',
                'numeric',
                'gt:price',
                'max:9999999999999.99',
            ],
            'cost_price' => ['nullable', 'numeric', 'min:0', 'max:9999999999999.99'],
            'short_description' => ['nullable', 'string', 'max:500'],
            'description' => ['nullable', 'string', 'max:100000'],
            'track_inventory' => ['required', 'boolean'],
            'stock_quantity' => [
                Rule::requiredIf(fn (): bool => ! $this->boolean('pre_order.enabled') && $this->boolean('track_inventory')),
                'nullable',
                'integer',
                'min:0',
            ],
            'low_stock_threshold' => [
                Rule::requiredIf(fn (): bool => ! $this->boolean('pre_order.enabled') && $this->boolean('track_inventory')),
                'nullable',
                'integer',
                'min:0',
                'max:4294967295',
            ],
            'allow_backorder' => ['required', 'boolean'],
            'weight_grams' => ['nullable', 'integer', 'min:0', 'max:4294967295'],
            'is_featured' => ['required', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:4294967295'],
            'published_at' => ['nullable', 'date'],
            'meta_title' => ['nullable', 'string', 'max:180'],
            'meta_description' => ['nullable', 'string', 'max:320'],
            'pre_order' => ['nullable', 'array'],
            'pre_order.enabled' => ['required', 'boolean'],
            'pre_order.status' => [Rule::requiredIf(fn (): bool => $this->boolean('pre_order.enabled')), 'nullable', Rule::enum(PreOrderStatus::class)],
            'pre_order.starts_at' => ['nullable', 'date'],
            'pre_order.ends_at' => ['nullable', 'date'],
            'pre_order.expected_release_at' => [Rule::requiredIf(fn (): bool => $this->boolean('pre_order.enabled')), 'nullable', 'date'],
            'pre_order.maximum_quantity' => ['nullable', 'integer', 'min:1', 'max:4294967295'],
            'pre_order.customer_purchase_limit' => ['nullable', 'integer', 'min:1', 'max:4294967295'],
            'pre_order.payment_rule' => [Rule::requiredIf(fn (): bool => $this->boolean('pre_order.enabled')), 'nullable', Rule::enum(PreOrderPaymentRule::class)],
            'pre_order.fixed_advance_amount' => ['nullable', 'numeric', 'min:0', 'max:9999999999999.99'],
            'pre_order.advance_percentage' => ['nullable', 'numeric', 'gt:0', 'max:100'],
            'pre_order.required_delivery_charge' => ['nullable', 'numeric', 'min:0', 'max:9999999999999.99'],
            'pre_order.allow_customer_cancellation' => ['required', 'boolean'],
            'pre_order.cancellation_until' => ['nullable', 'date'],
            'pre_order.cancellation_fee_percentage' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'pre_order.customer_message' => ['nullable', 'string', 'max:2000'],
            'pre_order.auto_convert_to_regular' => ['required', 'boolean'],
            'category_ids' => ['required', 'array', 'min:1', 'max:20'],
            'category_ids.*' => [
                'required',
                'integer',
                'distinct',
                Rule::exists('categories', 'id')->whereNull('deleted_at'),
            ],
            'author_ids' => ['nullable', 'array'],
            'author_ids.*' => [
                'integer',
                'distinct',
                Rule::exists('authors', 'id')->whereNull('deleted_at'),
            ],
            'translator_ids' => ['nullable', 'array'],
            'translator_ids.*' => [
                'integer',
                'distinct',
                Rule::exists('authors', 'id')->whereNull('deleted_at'),
            ],
            'editor_ids' => ['nullable', 'array'],
            'editor_ids.*' => [
                'integer',
                'distinct',
                Rule::exists('authors', 'id')->whereNull('deleted_at'),
            ],
            'publisher_id' => [
                'nullable',
                'integer',
                Rule::exists('publishers', 'id')->whereNull('deleted_at'),
            ],
            'edition' => ['nullable', 'string', 'max:120'],
            'binding' => ['nullable', 'string', 'max:80'],
            'print_type' => ['nullable', 'string', 'in:original,print_on_demand'],
            'isbn' => ['nullable', 'string', 'max:64'],
            'number_of_pages' => ['nullable', 'integer', 'min:1', 'max:100000'],
            'language' => ['nullable', 'string', 'max:64'],
            'country' => ['nullable', 'string', 'max:64'],
            'notice' => ['nullable', 'string', 'max:2000'],
            'sample_pdf' => [
                'nullable',
                'file',
                'mimes:pdf',
                'max:30720',
            ],
            'remove_sample_pdf' => ['nullable', 'boolean'],
            'primary_image' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp,avif',
                'max:5120',
            ],
            'media_primary_id' => [
                'nullable',
                'integer',
                Rule::exists('media', 'id'),
            ],
            'gallery_images' => [
                'nullable',
                'array',
                'max:'.config('catalog.max_gallery_images', 10),
            ],
            'gallery_images.*' => [
                'image',
                'mimes:jpg,jpeg,png,webp,avif',
                'max:5120',
            ],
            'media_gallery_ids' => [
                'nullable',
                'array',
            ],
            'media_gallery_ids.*' => [
                'integer',
                Rule::exists('media', 'id'),
            ],
            'primary_image_id' => [
                'nullable',
                'integer',
                Rule::exists('product_images', 'id')
                    ->where('product_id', $product->getKey()),
            ],
            'remove_image_ids' => ['nullable', 'array'],
            'remove_image_ids.*' => [
                'integer',
                'distinct',
                Rule::exists('product_images', 'id')
                    ->where('product_id', $product->getKey()),
            ],
        ];
    }

    public function after(): array
    {
        return [
            function (Validator $validator): void {
                $primaryImageId = $this->integer('primary_image_id');
                $removeImageIds = array_map(
                    'intval',
                    (array) $this->input('remove_image_ids', [])
                );

                if ($primaryImageId > 0 && in_array($primaryImageId, $removeImageIds, true)) {
                    $validator->errors()->add(
                        'primary_image_id',
                        'The selected primary image cannot also be removed.'
                    );
                }
            },
        ];
    }
}
