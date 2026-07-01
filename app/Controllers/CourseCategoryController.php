<?php

class CourseCategoryController
{
    public function index(): void
    {
        require_auth();

        view('categories.index', [
            'pageTitle'  => 'Course Categories — ' . app_config('name'),
            'categories' => CourseCategory::allWithStats(),
            'activeNav'  => 'categories',
            'success'    => flash('success'),
            'error'      => flash('error'),
        ]);
    }

    public function createForm(): void
    {
        require_auth();

        view('categories.form', [
            'pageTitle'  => 'Create Category — ' . app_config('name'),
            'category'   => null,
            'parents'    => CourseCategory::all(),
            'activeNav'  => 'categories',
            'error'      => flash('error'),
            'old'        => $_SESSION['_old_category'] ?? [],
        ]);

        unset($_SESSION['_old_category']);
    }

    public function store(): void
    {
        require_auth();

        $data = $this->validatedCategoryInput();
        $_SESSION['_old_category'] = $data;

        $error = $this->validateCategory($data);
        if ($error !== null) {
            flash('error', $error);
            redirect('/categories/create');
        }

        if (CourseCategory::nameExists($data['name'])) {
            flash('error', 'A category with this name already exists.');
            redirect('/categories/create');
        }

        if (!CourseCategory::create($this->normalizeCategoryData($data))) {
            flash('error', 'Unable to create category. Please try again.');
            redirect('/categories/create');
        }

        unset($_SESSION['_old_category']);
        flash('success', 'Category "' . $data['name'] . '" created successfully.');
        redirect('/categories');
    }

    public function editForm(): void
    {
        require_auth();

        $id = (int) ($_GET['id'] ?? 0);
        $category = CourseCategory::find($id);

        if ($category === null) {
            flash('error', 'Category not found.');
            redirect('/categories');
        }

        view('categories.form', [
            'pageTitle' => 'Edit Category — ' . app_config('name'),
            'category'  => $category,
            'parents'   => CourseCategory::allExcept($id),
            'activeNav' => 'categories',
            'error'     => flash('error'),
            'old'       => $_SESSION['_old_category'] ?? [],
        ]);

        unset($_SESSION['_old_category']);
    }

    public function update(): void
    {
        require_auth();

        $id = (int) ($_POST['id'] ?? 0);
        $category = CourseCategory::find($id);

        if ($category === null) {
            flash('error', 'Category not found.');
            redirect('/categories');
        }

        $data = $this->validatedCategoryInput();
        $_SESSION['_old_category'] = $data;

        $error = $this->validateCategory($data, $id);
        if ($error !== null) {
            flash('error', $error);
            redirect('/categories/edit?id=' . $id);
        }

        if (CourseCategory::nameExists($data['name'], $id)) {
            flash('error', 'A category with this name already exists.');
            redirect('/categories/edit?id=' . $id);
        }

        if (!CourseCategory::update($id, $this->normalizeCategoryData($data))) {
            flash('error', 'Unable to update category. Please try again.');
            redirect('/categories/edit?id=' . $id);
        }

        unset($_SESSION['_old_category']);
        flash('success', 'Category "' . $data['name'] . '" updated successfully.');
        redirect('/categories');
    }

    public function destroy(): void
    {
        require_auth();

        $id = (int) ($_POST['id'] ?? 0);
        $category = CourseCategory::find($id);

        if ($category === null) {
            flash('error', 'Category not found.');
            redirect('/categories');
        }

        if (CourseCategory::courseCount($id) > 0) {
            flash('error', 'Cannot delete a category that has courses assigned.');
            redirect('/categories');
        }

        if (CourseCategory::childCount($id) > 0) {
            flash('error', 'Cannot delete a category that has sub-categories.');
            redirect('/categories');
        }

        if (!CourseCategory::delete($id)) {
            flash('error', 'Unable to delete category. Please try again.');
            redirect('/categories');
        }

        flash('success', 'Category "' . $category['name'] . '" deleted successfully.');
        redirect('/categories');
    }

    private function validatedCategoryInput(): array
    {
        return [
            'name'      => trim($_POST['name'] ?? ''),
            'parent_id' => (int) ($_POST['parent_id'] ?? 0),
        ];
    }

    private function validateCategory(array $data, ?int $editId = null): ?string
    {
        if ($data['name'] === '') {
            return 'Category name is required.';
        }

        if (strlen($data['name']) > 150) {
            return 'Category name must be 150 characters or less.';
        }

        if ($editId !== null && $data['parent_id'] === $editId) {
            return 'A category cannot be its own parent.';
        }

        if ($data['parent_id'] > 0 && CourseCategory::find($data['parent_id']) === null) {
            return 'Selected parent category is invalid.';
        }

        return null;
    }

    private function normalizeCategoryData(array $data): array
    {
        $data['parent_id'] = $data['parent_id'] > 0 ? $data['parent_id'] : null;

        return $data;
    }
}
