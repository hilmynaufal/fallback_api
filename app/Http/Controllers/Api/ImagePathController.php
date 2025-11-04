<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ImagePath;
use App\Traits\FileUploadTrait;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class ImagePathController extends Controller
{
    use FileUploadTrait;

    /**
     * Display a listing of the resource.
     */
    public function index(): JsonResponse
    {
        try {
            $imagePaths = ImagePath::paginate(15);

            return response()->json([
                'success' => true,
                'message' => 'Data retrieved successfully',
                'data' => $imagePaths
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve data',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get all image paths by user ID.
     */
    public function getByUser(string $id_user): JsonResponse
    {
        try {
            $imagePaths = ImagePath::where('id_user', $id_user)
                ->paginate(15);

            return response()->json([
                'success' => true,
                'message' => 'Data retrieved successfully',
                'data' => $imagePaths
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve data',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): JsonResponse
    {
        try {
            $validated = $request->validate([
                'id' => 'required|integer|unique:image_paths,id',
                'id_user' => 'required|integer',
                'dokumentasi_foto_1' => 'required|file|image|mimes:jpg,jpeg,png,gif|max:5120',
                'dokumentasi_foto_2' => 'required|file|image|mimes:jpg,jpeg,png,gif|max:5120',
                'dokumentasi_foto_3' => 'required|file|image|mimes:jpg,jpeg,png,gif|max:5120',
            ]);

            // Upload files
            $data = [
                'id' => $validated['id'],
                'id_user' => $validated['id_user'],
                'dokumentasi_foto_1' => $this->uploadFile($request->file('dokumentasi_foto_1')),
                'dokumentasi_foto_2' => $this->uploadFile($request->file('dokumentasi_foto_2')),
                'dokumentasi_foto_3' => $this->uploadFile($request->file('dokumentasi_foto_3')),
            ];

            $imagePath = ImagePath::create($data);

            return response()->json([
                'success' => true,
                'message' => 'Data created successfully',
                'data' => $imagePath
            ], 201);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to create data',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id): JsonResponse
    {
        try {
            $imagePath = ImagePath::findOrFail($id);

            return response()->json([
                'success' => true,
                'message' => 'Data retrieved successfully',
                'data' => $imagePath
            ], 200);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Data not found'
            ], 404);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve data',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id): JsonResponse
    {
        try {
            $imagePath = ImagePath::findOrFail($id);

            $validated = $request->validate([
                'id_user' => 'sometimes|required|integer',
                'dokumentasi_foto_1' => 'nullable|file|image|mimes:jpg,jpeg,png,gif|max:5120',
                'dokumentasi_foto_2' => 'nullable|file|image|mimes:jpg,jpeg,png,gif|max:5120',
                'dokumentasi_foto_3' => 'nullable|file|image|mimes:jpg,jpeg,png,gif|max:5120',
            ]);

            $data = [];

            // Update id_user if provided
            if (isset($validated['id_user'])) {
                $data['id_user'] = $validated['id_user'];
            }

            // Handle file upload for dokumentasi_foto_1
            if ($request->hasFile('dokumentasi_foto_1')) {
                // Delete old file
                $this->deleteFile($imagePath->dokumentasi_foto_1);
                // Upload new file
                $data['dokumentasi_foto_1'] = $this->uploadFile($request->file('dokumentasi_foto_1'));
            }

            // Handle file upload for dokumentasi_foto_2
            if ($request->hasFile('dokumentasi_foto_2')) {
                // Delete old file
                $this->deleteFile($imagePath->dokumentasi_foto_2);
                // Upload new file
                $data['dokumentasi_foto_2'] = $this->uploadFile($request->file('dokumentasi_foto_2'));
            }

            // Handle file upload for dokumentasi_foto_3
            if ($request->hasFile('dokumentasi_foto_3')) {
                // Delete old file
                $this->deleteFile($imagePath->dokumentasi_foto_3);
                // Upload new file
                $data['dokumentasi_foto_3'] = $this->uploadFile($request->file('dokumentasi_foto_3'));
            }

            $imagePath->update($data);

            return response()->json([
                'success' => true,
                'message' => 'Data updated successfully',
                'data' => $imagePath->fresh()
            ], 200);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Data not found'
            ], 404);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to update data',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Remove the specified resource from storage (soft delete).
     * Note: Files are NOT deleted from server on soft delete.
     */
    public function destroy(string $id): JsonResponse
    {
        try {
            $imagePath = ImagePath::findOrFail($id);

            // Soft delete only - files remain on server
            $imagePath->delete();

            return response()->json([
                'success' => true,
                'message' => 'Data deleted successfully'
            ], 200);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Data not found'
            ], 404);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to delete data',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
