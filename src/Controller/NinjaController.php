<?php
namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class NinjaController extends AbstractController {
    
    #[Route('/ninja/number')]
    public function number(): Response
    {
        $number = random_int(0, 100);

        return new Response(
            '<html lang="pt-BR"><body>Ninja number '.$number.'</body></html>'
        );
    }
}
