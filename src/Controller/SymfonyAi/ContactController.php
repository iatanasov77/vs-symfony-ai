<?php namespace App\Controller\SymfonyAi;

use Vankosoft\ApplicationBundle\Controller\ContactController as BaseContactController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\Request;

use Symfony\Component\Mailer\MailerInterface;
use Symfony\Contracts\Translation\TranslatorInterface;

use Vankosoft\UsersBundle\Component\UserNotifications;
use Vankosoft\ApplicationBundle\Form\ContactForm;

use Doctrine\Persistence\ManagerRegistry;

class ContactController extends BaseContactController
{
    use GlobalFormsTrait;
    
    /** @var ManagerRegistry **/
    protected $doctrine;
    
    /** @var TranslatorInterface */
    protected $translator;
    
    public function __construct(
        array $params,
        MailerInterface $mailer,
        UserNotifications $notifications,
        ManagerRegistry $doctrine,
        TranslatorInterface $translator
    ) {
        parent::__construct( $params, $mailer, $notifications );
        
        $this->doctrine     = $doctrine;
        $this->translator   = $translator;
    }
    
    public function index( Request $request ): Response
    {
        $form   = $this->createForm( ContactForm::class, null, ['method' => 'POST'] );
        
        $form->handleRequest( $request );
        if( $form->isSubmitted() && $form->isValid() ) {
            $this->sendEmail( $form->getData(), $this->params['contactEmail'] );
			$this->addFlash(
                'success',
                $this->translator->trans( 'vs_application.template.contact_page.alert_success', [], 'VSApplicationBundle' )
            );
            
            return $this->redirect( $this->generateUrl( 'vs_application_contact' ) );
        }
        
        return $this->render( '@VSApplication/Pages/contact.html.twig', [
            'form'              => $form->createView(),
            'contactEmail'      => $this->params['contactEmail'],
            'showAddress'       => $this->params['showAddress'],
            'showPhone'         => $this->params['showPhone'],
			'showMap'           => $this->params['showMap'],
            'googleMap'         => $this->params['googleMap'],
            'googleLargeMap'    => $this->params['googleLargeMap'],
            
            'shoppingCart'      => $this->getShoppingCart( $request ),
            'searchProductForm' => $this->searchProductForm(),
        ]);
    }
}
