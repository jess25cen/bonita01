<?php
/**
 * Modelo de Cursos de Belleza - Bonita Shop Academia
 */

namespace App\Models;

use App\Config\Database;

class CourseModel
{
    /**
     * Retorna todos los cursos profesionales de belleza
     */
    public function getAll(): array
    {
        $pdo = Database::getConnection();
        if ($pdo !== null) {
            try {
                $rows = $pdo->query("SELECT * FROM courses WHERE active = 1 ORDER BY sort_order ASC")->fetchAll();
                if (!empty($rows)) {
                    foreach ($rows as &$row) {
                        $row['id'] = (int)$row['id'];
                        $row['price'] = (int)$row['price'];
                        $row['topics'] = !empty($row['topics']) ? json_decode($row['topics'], true) : [];
                    }
                    return $rows;
                }
            } catch (\Throwable $e) {
                // Fallback al repositorio integrado
            }
        }

        return $this->getSeedData();
    }

    /**
     * Filtra cursos por coincidencia exacta o por primeras letras del nombre del curso
     */
    public function filterByQuery(string $query): array
    {
        $courses = $this->getAll();
        $query = trim($query);
        if ($query === '') {
            return $courses;
        }

        $scores = [];
        $matched = [];
        foreach ($courses as $course) {
            $score = max(
                matchTitleByPrefix($course['name'], $query),
                matchTitleByPrefix($course['short_name'], $query)
            );
            if ($score > 0) {
                $scores[$course['id']] = $score;
                $matched[] = $course;
            }
        }

        usort($matched, fn($a, $b) => ($scores[$b['id']] ?? 0) <=> ($scores[$a['id']] ?? 0));
        return $matched;
    }

    /**
     * Busca un curso por ID o slug
     */
    public function find($identifier): ?array
    {
        foreach ($this->getAll() as $course) {
            if ((string)$course['id'] === (string)$identifier || $course['slug'] === (string)$identifier) {
                return $course;
            }
        }
        return null;
    }

    /**
     * Los 5 cursos oficiales de Bonita Shop Academia
     */
    private function getSeedData(): array
    {
        return [
            [
                'id'           => 1,
                'slug'         => 'extension-de-pestanas',
                'name'         => 'Extensión de Pestañas',
                'short_name'   => 'Extensión de Pestañas',
                'icon'         => 'bi bi-eye',
                'modality'     => 'Presencial práctico (Itauguá)',
                'duration'     => '4 semanas (16 horas prácticas)',
                'schedule'     => 'Sábados de 08:30 a 12:30 hs',
                'price'        => 450000,
                'includes_kit' => 'Incluye kit inicial de pinzas, blisters y adhesivo profesional',
                'certificate'  => 'Certificado avalado por Bonita Shop Academia',
                'description'  => 'Aprende desde cero las técnicas más solicitadas en diseño de miradas: Pelo a Pelo Clásico, Efecto Rímel y Volumen Tecnológico con bioseguridad profesional.',
                'topics'       => [
                    'Anatomía ocular, ciclo de la pestaña natural y bioseguridad',
                    'Visagismo, mapping personalizado según tipo de ojo',
                    'Aislamiento correcto, control de adhesivo y retención duradera',
                    'Remoción segura, service y práctica real con modelo',
                ],
                'image'        => url('public/images/extension-pestanas.jpg'),
                'sort_order'   => 1,
            ],
            [
                'id'           => 2,
                'slug'         => 'unas-soft-gel',
                'name'         => 'Uñas Soft Gel',
                'short_name'   => 'Uñas Soft Gel',
                'icon'         => 'bi bi-gem',
                'modality'     => 'Presencial práctico (Itauguá)',
                'duration'     => '4 semanas (16 horas prácticas)',
                'schedule'     => 'Martes y Jueves de 14:00 a 16:00 hs',
                'price'        => 420000,
                'includes_kit' => 'Materiales de práctica en aula + guía impresa paso a paso',
                'certificate'  => 'Certificado avalado por Bonita Shop Academia',
                'description'  => 'Domina el sistema de extensión Soft Gel de acabado natural y alta durabilidad, preparación correcta de la lámina ungueal, esmaltado semipermanente y encapsulados.',
                'topics'       => [
                    'Preparación química y mecánica sin dañar la uña natural',
                    'Manicura combinada y limpieza prolija de cutícula',
                    'Adherencia perfecta de tips Soft Gel sin burbujas ni desprendimientos',
                    'Nivelación, baby boomer, french minimalista y retiro seguro',
                ],
                'image'        => 'https://images.unsplash.com/photo-1604654894610-df63bc536371?auto=format&fit=crop&w=720&q=80',
                'sort_order'   => 2,
            ],
            [
                'id'           => 3,
                'slug'         => 'cosmetria',
                'name'         => 'Cosmetría Facial Profesional',
                'short_name'   => 'Cosmetría',
                'icon'         => 'bi bi-flower3',
                'modality'     => 'Presencial teórico-práctico',
                'duration'     => '8 semanas (32 horas académicas)',
                'schedule'     => 'Miércoles de 13:30 a 17:30 hs',
                'price'        => 680000,
                'includes_kit' => 'Insumos dermocosméticos en gabinete + recetario de protocolos',
                'certificate'  => 'Certificado Profesional en Cosmetría Estética',
                'description'  => 'Fórmate en diagnóstico biotipológico de la piel, protocolos de limpieza facial profunda, hidratación intensiva, control de acné/manchas y química cosmética aplicada.',
                'topics'       => [
                    'Biotipos y fototipos cutáneos: ficha clínica y evaluación',
                    'Protocolo completo de higiene facial profunda y extracciones',
                    'Uso profesional de ácidos suaves, sérums, mascarillas y aparatología básica',
                    'Armado de rutinas domiciliarias rentables para tus clientas',
                ],
                'image'        => 'https://images.unsplash.com/photo-1570172619644-dfd03ed5d881?auto=format&fit=crop&w=720&q=80',
                'sort_order'   => 3,
            ],
            [
                'id'           => 4,
                'slug'         => 'colorimetria-capilar',
                'name'         => 'Colorimetría de Cabellos',
                'short_name'   => 'Colorimetría de Cabellos',
                'icon'         => 'bi bi-palette',
                'modality'     => 'Presencial intensivo con práctica',
                'duration'     => '6 semanas (24 horas prácticas)',
                'schedule'     => 'Lunes de 08:30 a 12:30 hs',
                'price'        => 590000,
                'includes_kit' => 'Carta de diagnóstico, oxidantes y productos de práctica en salón',
                'certificate'  => 'Certificado Especialista en Colorimetría',
                'description'  => 'Comprende la estrella de Oswald, fondos de decoloración, neutralización exacta de reflejos no deseados, cobertura perfecta de canas, balayage y mechas iluminadas.',
                'topics'       => [
                    'Estrella cromática, alturas de tono, reflejos y neutralizaciones',
                    'Diagnóstico de porosidad y formulación matemática del color',
                    'Técnicas modernas de balayage, babylights y contorno luminoso',
                    'Cobertura 100% de canas, baño de luz y cierre técnico post-color',
                ],
                'image'        => 'https://images.unsplash.com/photo-1562322140-8baeececf3df?auto=format&fit=crop&w=720&q=80',
                'sort_order'   => 4,
            ],
            [
                'id'           => 5,
                'slug'         => 'peluqueria-profesional',
                'name'         => 'Peluquería Integral',
                'short_name'   => 'Peluquería',
                'icon'         => 'bi bi-scissors',
                'modality'     => 'Presencial práctico en salón escuela',
                'duration'     => '10 semanas (40 horas prácticas)',
                'schedule'     => 'Viernes de 13:30 a 17:30 hs',
                'price'        => 650000,
                'includes_kit' => 'Uso de equipamiento del salón + guía técnica de cortes',
                'certificate'  => 'Certificado en Peluquería y Estilismo Profesional',
                'description'  => 'Curso completo para iniciar tu propio salón: lavado terapéutico, brushing pulido, ondas de salón, cortes femeninos comerciales, nutrición capilar y atención al cliente.',
                'topics'       => [
                    'Diagnóstico capilar, tratamientos de nutrición, botox y cauterización',
                    'Técnicas de brushing liso, volumen, ondas al agua y peinados sociales',
                    'Cortes femeninos: recto, en capas, mariposa, desmechado y flequillos',
                    'Gestión de costos, presupuesto de servicios y fidelización de clientas',
                ],
                'image'        => 'https://images.unsplash.com/photo-1560066984-138dadb4c035?auto=format&fit=crop&w=720&q=80',
                'sort_order'   => 5,
            ],
        ];
    }
}
