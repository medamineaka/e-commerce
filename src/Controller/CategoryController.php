<?php
namespace App\Controller;
use App\Repository\CategoryRepository;
use App\Repository\ProductRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
final class CategoryController extends AbstractController
{
    #[Route('/categories', name: 'app_categories')]
    public function browse(CategoryRepository $categoryRepository): Response
    {
        return $this->render('category/browse.html.twig', [
            'categories' => $categoryRepository->findAll(),
        ]);
    }
    #[Route('/category/{id}/products', name: 'app_category_products')]
    public function products(int $id, CategoryRepository $categoryRepository, ProductRepository $productRepository): Response
    {
        $category = $categoryRepository->find($id);
        if (!$category) {
            throw $this->createNotFoundException('Categorie introuvable');
        }
        return $this->render('category/products.html.twig', [
            'category' => $category,
            'products' => $productRepository->findBy(['category' => $category]),
        ]);
    }
}
