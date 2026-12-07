<?php

namespace Modules\Admin\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Slider\StoreSliderRequest;
use App\Http\Requests\Admin\Slider\UpdateSliderRequest;
use App\Models\Slider;
use App\Services\SliderService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class SliderController extends Controller
{
    public function __construct(
        private readonly SliderService $sliderService
    ) {
    }

    public function index(): View
    {
        $this->requirePermission('slider.view');
        return view('admin::sliders.index', [
            'sliders' => $this->sliderService->paginate(),
        ]);
    }

    public function create(): View
    {
        $this->requirePermission('slider.create');
        return view('admin::sliders.create', [
            'slider' => new Slider(),
        ]);
    }

    public function store(
        StoreSliderRequest $request
    ): RedirectResponse {
        $data = $request->validated();
        $image = ($request->hasFile('image') && $request->file('image')->isValid()) ? $request->file('image') : null;

        unset($data['image']);

        $data['is_active'] = $request->boolean('is_active');
        $data['open_in_new_tab'] = $request->boolean('open_in_new_tab');

        $this->sliderService->create(
            $data,
            $image
        );

        return redirect()
            ->route('admin.sliders.index')
            ->with(
                'success',
                'Hero slider created successfully.'
            );
    }

    public function edit(Slider $slider): View
    {
        $this->requirePermission('slider.update');
        return view('admin::sliders.edit', [
            'slider' => $slider,
        ]);
    }

    public function update(
        UpdateSliderRequest $request,
        Slider $slider
    ): RedirectResponse {
        $data = $request->validated();
        $image = ($request->hasFile('image') && $request->file('image')->isValid()) ? $request->file('image') : null;

        unset($data['image']);

        $data['is_active'] = $request->boolean('is_active');
        $data['open_in_new_tab'] = $request->boolean('open_in_new_tab');

        $this->sliderService->update(
            $slider,
            $data,
            $image
        );

        return redirect()
            ->route('admin.sliders.index')
            ->with(
                'success',
                'Hero slider updated successfully.'
            );
    }

    public function destroy(
        Slider $slider
    ): RedirectResponse {
        $this->requirePermission('slider.delete');
        $this->sliderService->delete($slider);

        return redirect()
            ->route('admin.sliders.index')
            ->with(
                'success',
                'Hero slider deleted successfully.'
            );
    }

    private function requirePermission(string $permission): void
    {
        abort_unless(request()->user('admin')?->can($permission) === true, 403);
    }

}