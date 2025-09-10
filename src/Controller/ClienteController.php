<?php

namespace App\Controller;

use App\Entity\Clientes;
use App\Repository\ClientesRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Validator\Validator\ValidatorInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

final class ClienteController extends AbstractController
{
    #[Route('/api/clientes', name: 'create_cliente', methods: ['POST'])]
    public function create(Request $request, EntityManagerInterface $em, ValidatorInterface $validator): JsonResponse
    {
        $data = json_decode($request->getContent(), true);

        $cliente = new Clientes();
        $cliente->setNombre($data['nombre']);
        $cliente->setCorreo($data['correo']);
        $cliente->setTelefono($data['telefono']);
        $cliente->setDireccion($data['direccion']);
        $cliente->setPuntos(0);  // O establecer puntos como desees
        $cliente->setEstado('activo');  // Establecer estado como 'activo' por defecto
        $cliente->setCreadoEn(new \DateTime());

        // Validar la entidad
        $errors = $validator->validate($cliente);
        if (count($errors) > 0) {
            return $this->json($errors, 400);
        }

        // Persistir en la base de datos
        $em->persist($cliente);
        $em->flush();

        return $this->json([
            'message' => 'Cliente creado exitosamente.',
            'cliente' => $cliente
        ], 201);
    }

    #[Route('/api/clientes', name: 'get_all_clientes', methods: ['GET'])]
    public function getAll(ClientesRepository $clientesRepository): JsonResponse
    {
        $clientes = $clientesRepository->findAll();

        $data = [];
        foreach ($clientes as $cliente) {
            $data[] = [
                'id' => $cliente->getId(),
                'nombre' => $cliente->getNombre(),
                'correo' => $cliente->getCorreo(),
                'telefono' => $cliente->getTelefono(),
                'direccion' => $cliente->getDireccion(),
                'puntos' => $cliente->getPuntos(),
                'estado' => $cliente->getEstado(),
                'creado_en' => $cliente->getCreadoEn()->format('Y-m-d H:i:s'),
            ];
        }

        return $this->json($data);
    }

    #[Route('/api/clientes/{id}', name: 'get_cliente', methods: ['GET'])]
    public function get(int $id, ClientesRepository $clientesRepository): JsonResponse
    {
        $cliente = $clientesRepository->find($id);

        if (!$cliente) {
            return $this->json(['message' => 'Cliente no encontrado'], 404);
        }

        return $this->json([
            'id' => $cliente->getId(),
            'nombre' => $cliente->getNombre(),
            'correo' => $cliente->getCorreo(),
            'telefono' => $cliente->getTelefono(),
            'direccion' => $cliente->getDireccion(),
            'puntos' => $cliente->getPuntos(),
            'estado' => $cliente->getEstado(),
            'creado_en' => $cliente->getCreadoEn()->format('Y-m-d H:i:s'),
        ]);
    }

    #[Route('/api/clientes/{id}', name: 'update_cliente', methods: ['PUT'])]
    public function update(int $id, Request $request, ClientesRepository $clientesRepository, EntityManagerInterface $em): JsonResponse
    {
        $cliente = $clientesRepository->find($id);

        if (!$cliente) {
            return $this->json(['message' => 'Cliente no encontrado'], 404);
        }

        $data = json_decode($request->getContent(), true);

        // Actualizar los campos del cliente con los datos proporcionados
        $cliente->setNombre($data['nombre'] ?? $cliente->getNombre());
        $cliente->setCorreo($data['correo'] ?? $cliente->getCorreo());
        $cliente->setTelefono($data['telefono'] ?? $cliente->getTelefono());
        $cliente->setDireccion($data['direccion'] ?? $cliente->getDireccion());
        $cliente->setEstado($data['estado'] ?? $cliente->getEstado());

        // Actualizar los puntos si se proporcionan en la solicitud
        if (isset($data['puntos'])) {
            $cliente->setPuntos($data['puntos']);
        }

        // Persistir los cambios en la base de datos
        $em->flush();

        return $this->json([
            'message' => 'Cliente actualizado exitosamente',
            'cliente' => [
                'id' => $cliente->getId(),
                'nombre' => $cliente->getNombre(),
                'correo' => $cliente->getCorreo(),
                'telefono' => $cliente->getTelefono(),
                'direccion' => $cliente->getDireccion(), 
                'puntos' => $cliente->getPuntos(),  // Asegúrate de devolver los puntos actualizados
                'estado' => $cliente->getEstado(),
                'creado_en' => $cliente->getCreadoEn()->format('Y-m-d H:i:s'),
            ]
        ]);
    }


    #[Route('/api/clientes/{id}', name: 'delete_cliente', methods: ['DELETE'])]
    public function delete(int $id, ClientesRepository $clientesRepository, EntityManagerInterface $em): JsonResponse
    {
        $cliente = $clientesRepository->find($id);

        if (!$cliente) {
            return $this->json(['message' => 'Cliente no encontrado'], 404);
        }

        $em->remove($cliente);
        $em->flush();

        return $this->json(['message' => 'Cliente eliminado exitosamente']);
    }
}
