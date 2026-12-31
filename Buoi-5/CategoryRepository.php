<?php
require_once __DIR__ . '/db.php';

function findAllCategories(): array {
    $sql = 'SELECT id, name, slug, status FROM categories ORDER BY id';
    return db()->query($sql)->fetchAll();
}

function createCategory(string $name, string $slug): void {
    $stmt = db()->prepare('INSERT INTO categories (name, slug) VALUES (:name, :slug)');
    $stmt->execute(['name' => $name, 'slug' => $slug]);
}

function findCategoryById(int $id): ?array {
    $stmt = db()->prepare('SELECT id, name, slug FROM categories WHERE id = :id');
    $stmt->execute(['id' => $id]);
    return $stmt->fetch() ?: null;
}

function updateCategory(int $id, string $name, string $slug): void {
    $stmt = db()->prepare('UPDATE categories SET name = :name, slug = :slug WHERE id = :id');
    $stmt->execute(['id' => $id, 'name' => $name, 'slug' => $slug]);
}

function searchCategories(string $keyword): array {
    $stmt = db()->prepare('SELECT id, name FROM categories WHERE name LIKE :kw ORDER BY id');
    $stmt->execute(['kw' => '%' . $keyword . '%']);
    return $stmt->fetchAll();
}

function deleteCategory(int $id): void {
    $stmt = db()->prepare('DELETE FROM categories WHERE id = :id');
    $stmt->execute(['id' => $id]);
}