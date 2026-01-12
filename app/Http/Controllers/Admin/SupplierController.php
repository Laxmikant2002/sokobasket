<?php

namespace App\Http\Controllers\Admin;

use Exception;
use App\Services\SupplierService;
use Illuminate\Support\Str;
use App\Http\Requests\SupplierRequest;
use App\Http\Requests\PaginateRequest;
use App\Http\Resources\SupplierResource;
use App\Models\Supplier;

class SupplierController extends AdminController
{
    private SupplierService $supplierService;

    public function __construct(SupplierService $supplierService)
    {
        parent::__construct();
        $this->supplierService = $supplierService;
        $this->middleware(['permission:settings'])->only('store', 'update', 'destroy', 'show');
    }

    public function index(PaginateRequest $request): \Illuminate\Http\Response | \Illuminate\Http\Resources\Json\AnonymousResourceCollection | \Illuminate\Contracts\Foundation\Application | \Illuminate\Contracts\Routing\ResponseFactory
    {
        try {
            return SupplierResource::collection($this->supplierService->list($request));
        } catch (Exception $exception) {
            return response(['status' => false, 'message' => $exception->getMessage()], 422);
        }
    }

    public function store(SupplierRequest $request): \Illuminate\Http\Response | SupplierResource | \Illuminate\Contracts\Foundation\Application | \Illuminate\Contracts\Routing\ResponseFactory
    {
        try {
            $supplier = new Supplier();
            if ($request->hasFile('image')) {
             $file = $request->file('image');
            $image =Str::slug($request->input('email')).".".$file->getClientOriginalExtension();;
            $destinationPath ='storage/uploads/image/supplier/';
            $existingFilePath = public_path($destinationPath . $image);
                if (file_exists($existingFilePath)) {
                    // Delete the existing file
                    unlink($existingFilePath);
                }
            $file->move($destinationPath,$image);
            $supplier->image_url = asset($destinationPath.$image);
            }
            $supplier->fill($request->except('image_url','image'));
            return new SupplierResource($this->supplierService->store($supplier));
        } catch (Exception $exception) {
            return response(['status' => false, 'message' => $exception->getMessage()], 422);
        }
    }

    public function update(SupplierRequest $request, Supplier $supplier): \Illuminate\Http\Response | SupplierResource | \Illuminate\Contracts\Foundation\Application | \Illuminate\Contracts\Routing\ResponseFactory
    {
        try {
            return new SupplierResource($this->supplierService->update($request, $supplier));
        } catch (Exception $exception) {
            return response(['status' => false, 'message' => $exception->getMessage()], 422);
        }
    }

    public function destroy(Supplier $supplier): \Illuminate\Http\Response | \Illuminate\Contracts\Foundation\Application | \Illuminate\Contracts\Routing\ResponseFactory
    {
        try {
            $this->supplierService->destroy($supplier);
            return response('', 202);
        } catch (Exception $exception) {
            return response(['status' => false, 'message' => $exception->getMessage()], 422);
        }
    }

    public function show(Supplier $supplier): \Illuminate\Http\Response | SupplierResource | \Illuminate\Contracts\Foundation\Application | \Illuminate\Contracts\Routing\ResponseFactory
    {
        try {
            return new SupplierResource($this->supplierService->show($supplier));
        } catch (Exception $exception) {
            return response(['status' => false, 'message' => $exception->getMessage()], 422);
        }
    }
}
