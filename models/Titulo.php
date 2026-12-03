<?php
declare(strict_types=1);

final class Titulo
{
    public function __construct(private PDO $db) {}

    public function getAll(): array
    {
        $sql = 'SELECT t.*, p.nombre_pub FROM titulos t
                LEFT JOIN publicadores p ON p.id_pub = t.id_pub ORDER BY t.titulo';
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getById(string $id): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM titulos WHERE id_titulo = :id');
        $stmt->execute(['id' => $id]);
        return $stmt->fetch() ?: null;
    }

    public function getPublicadores(): array
    {
        $stmt = $this->db->prepare('SELECT id_pub, nombre_pub FROM publicadores ORDER BY nombre_pub');
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getCountsByType(): array
    {
        $sql = 'SELECT tipo, COUNT(*) AS total FROM titulos GROUP BY tipo ORDER BY total DESC, tipo ASC LIMIT 8';
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function create(array $data): bool
    {
        $sql = 'INSERT INTO titulos (id_titulo,titulo,tipo,id_pub,precio,avance,total_ventas,notas,fecha_pub,contrato)
                VALUES (:id,:titulo,:tipo,:id_pub,:precio,:avance,:ventas,:notas,:fecha,:contrato)';
        return $this->db->prepare($sql)->execute($this->values($data));
    }

    public function update(string $id, array $data): bool
    {
        $sql = 'UPDATE titulos SET titulo=:titulo,tipo=:tipo,id_pub=:id_pub,precio=:precio,avance=:avance,
                total_ventas=:ventas,notas=:notas,fecha_pub=:fecha,contrato=:contrato WHERE id_titulo=:id';
        $values = $this->values($data);
        unset($values['id']);
        $values['id'] = $id;
        return $this->db->prepare($sql)->execute($values);
    }

    public function delete(string $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM titulos WHERE id_titulo = :id');
        return $stmt->execute(['id' => $id]);
    }

    private function values(array $data): array
    {
        $price = trim((string)($data['precio'] ?? ''));
        $advance = trim((string)($data['avance'] ?? ''));
        $sales = trim((string)($data['total_ventas'] ?? ''));
        return [
            'id' => strtoupper(trim((string)($data['id_titulo'] ?? ''))),
            'titulo' => trim((string)($data['titulo'] ?? '')),
            'tipo' => trim((string)($data['tipo'] ?? '')),
            'id_pub' => trim((string)($data['id_pub'] ?? '')),
            'precio' => $price === '' ? null : $price,
            'avance' => $advance === '' ? null : $advance,
            'ventas' => $sales === '' ? null : $sales,
            'notas' => trim((string)($data['notas'] ?? '')),
            'fecha' => trim((string)($data['fecha_pub'] ?? '')),
            'contrato' => isset($data['contrato']) ? '1' : '0',
        ];
    }
}
