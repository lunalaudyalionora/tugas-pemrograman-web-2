<x-App title="Edit Category">
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow-lg border-0 rounded-4">
                <div class="card-body p-4">
                    <h4 class="fw-bold text-success mb-1">✨ Edit Category</h4>
                    <p class="text-muted small mb-4">Lengkapi data category UMKM kamu di bawah ini</p>

                    <form action="{{ url('/category/'.$category->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label class="form-label small">Name Category</label>
                            <input type="text" name="name" value="{{ $category->name }}" class="form-control rounded-3" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small">Slug</label>
                            <input type="text" name="slug" value="{{ $category->slug }}" class="form-control rounded-3" readonly>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small">Description</label>
                            <textarea name="description" class="form-control rounded-3" rows="3">{{ $category->description }}</textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small">Icon</label>
                            <input type="text" name="icon" value="{{ $category->icon }}" class="form-control rounded-3" placeholder="contoh: 🍜 atau fas fa-store">
                        </div>

                        <div class="mb-4">
                            <label class="form-label small">Status</label>
                            <select name="status" class="form-control rounded-3">
                                <option value="aktif" {{ $category->status == 'aktif' ? 'selected' : '' }}>aktif</option>
                                <option value="nonaktif" {{ $category->status == 'nonaktif' ? 'selected' : '' }}>nonaktif</option>
                            </select>
                        </div>

                        <div class="d-flex gap-2">
                            <a href="{{ url('/category') }}" class="btn btn-warning rounded-3 px-4">Back</a>
                            <button type="submit" class="btn btn-success rounded-3 px-4">Update</button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</div>
</x-App>