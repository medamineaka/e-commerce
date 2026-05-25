<?php
namespace App\Controller;

use App\Cart\CartHandler;
use App\Repository\ProductRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class CartController extends AbstractController
{
    public function __construct(private CartHandler $cartHandler) {}

    #[Route('/cart', name: 'app_cart')]
    public function index(ProductRepository $productRepository): Response
    {
        $items = $this->cartHandler->getItems();
        $cartItems = [];
        $total = 0;
        foreach ($items as $id => $quantity) {
            $product = $productRepository->find($id);
            if ($product) {
                $cartItems[] = ['product' => $product, 'quantity' => $quantity];
                $total += $product->getPrice() * $quantity;
            }
        }
        return $this->render('cart/index.html.twig', [
            'cartItems' => $cartItems,
            'total' => $total,
        ]);
    }

    #[Route('/cart/add/{id}', name: 'app_cart_add')]
    public function add(int $id): Response
    {
        $this->cartHandler->add($id);
        return $this->redirectToRoute('app_cart');
    }

    #[Route('/cart/remove/{id}', name: 'app_cart_remove')]
    public function remove(int $id): Response
    {
        $this->cartHandler->remove($id);
        return $this->redirectToRoute('app_cart');
    }
}
