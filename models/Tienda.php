<?php
declare(strict_types=1);

final class Tienda
{
    public function __construct(private PDO $db) {}

    public function getAll(): array
    {
        $stmt = $this->db->prepare('SELECT * FROM tiendas ORDER BY nombre_tienda');
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getById(string $id): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM tiendas WHERE id_tienda = :id');
        $stmt->execute(['id' => $id]);
        return $stmt->fetch() ?: null;
    }

    public function create(array $data): bool
    {
        $sql = 'INSERT INTO tiendas (id_tienda, nombre_tienda, direcc_tienda, ciudad, estado, pais, cod_postal, terminos)
                VALUES (:id, :nombre, :direccion, :ciudad, :estado, :pais, :postal, :terminos)';
        $stmt = $this->db->prepare($sql);
        return $stmt->execute($this->values($data));
    }

    public function update(string $id, array $data): bool
    {
        $sql = 'UPDATE tiendas SET nombre_tienda=:nombre, direcc_tienda=:direccion, ciudad=:ciudad,
                estado=:estado, pais=:pais, cod_postal=:postal, terminos=:terminos WHERE id_tienda=:id';
        $values = $this->values($data);
        $values['id'] = $id;
        return $this->db->prepare($sql)->execute($values);
    }

    public function delete(string $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM tiendas WHERE id_tienda = :id');
        return $stmt->execute(['id' => $id]);
    }

    private function values(array $data): array
    {
        return [
            'id' => trim((string)($data['id_tienda'] ?? '')),
            'nombre' => trim((string)($data['nombre_tienda'] ?? '')),
            'direccion' => trim((string)($data['direcc_tienda'] ?? '')),
            'ciudad' => trim((string)($data['ciudad'] ?? '')),
            'estado' => strtoupper(trim((string)($data['estado'] ?? ''))),
            'pais' => strtoupper(trim((string)($data['pais'] ?? ''))),
            'postal' => trim((string)($data['cod_postal'] ?? '')),
            'terminos' => trim((string)($data['terminos'] ?? '')),
        ];
    }
}
