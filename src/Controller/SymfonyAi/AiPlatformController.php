<?php namespace App\Controller\SymfonyAi;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

use Symfony\AI\Platform\PlatformInterface;
use Symfony\AI\Platform\Message\Message;
use Symfony\AI\Platform\Message\MessageBag;
use App\Component\AI\Dto\InvoiceData;

class AiPlatformController extends AbstractController
{
    /** @var PlatformInterface */
    private $platform;
    
    public function __construct(
        PlatformInterface $platform
    ) {
        $this->platform = $platform;
    }
    
    public function testOpenAiModelGPT6Luna( Request $request ): Response
    {
        $model = 'gpt-6-luna';
        
        $text = 'write a haiku about ai';
        $bag = new MessageBag( Message::forSystem( 'Извлечи данни.' ), Message::ofUser( $text ) );
        $res = $this->platform->invoke( $model, $bag, ['response_format' => InvoiceData::class] );
        
        /** @var InvoiceData $dto */
        $dto = $res->asObject();
        
        return $this->render( 'Pages/AiPlatform/test_openai.html.twig', [
            'response'  => $dto,
        ]);
    }
    
    public function testOpenAiModelGPT4oMini( Request $request ): Response
    {
        $model = 'gpt-4o-mini';
        
        $text = 'write a haiku about ai';
        $bag = new MessageBag( Message::forSystem( 'Извлечи данни.' ), Message::ofUser( $text ) );
        $res = $this->platform->invoke( $model, $bag, ['response_format' => InvoiceData::class] );
        
        /** @var InvoiceData $dto */
        $dto = $res->asObject();
        
        return $this->render( 'Pages/AiPlatform/test_openai.html.twig', [
            'response'  => $dto,
        ]);
    }
}
