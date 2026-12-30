<?php namespace App\Controller\SymfonyAi;

use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Form\FormInterface;
use Symfony\Component\Security\Core\User\UserInterface;
use Doctrine\Persistence\ManagerRegistry;
use Vankosoft\UsersSubscriptionsBundle\Component\PayedService\SubscriptionPeriod;
use Vankosoft\PaymentBundle\Model\Interfaces\OrderInterface;

use App\Entity\Payment\Order;
use App\Form\SearchProductForm;

trait GlobalFormsTrait
{
    protected function getShoppingCart( Request $request ): OrderInterface
    {
        $session = $request->getSession();
        $session->start();  // Ensure Session is Started
        
        $cartId         = $session->get( 'vs_payment_basket_id' );
        $shoppingCart   = $cartId ? $this->_getDoctrine()->getRepository( Order::class )->find( $cartId ) : null;
        if ( ! $shoppingCart ) {
            $shoppingCart   = new Order();
            
            $shoppingCart->setUser( $this->_getAppUser() );
            $shoppingCart->setSessionId( $session->getId() );
            
            $this->_getDoctrine()->getManager()->persist( $shoppingCart );
            $this->_getDoctrine()->getManager()->flush();
        }
        
        return $shoppingCart;
    }
    
    protected function searchProductForm(): FormInterface
    {
        $form = $this->createForm( SearchProductForm::class, null, ['method' => 'POST'] );
        
        return $form;
    }
    
    protected function _getAppUser():? UserInterface
    {
        if ( $this->container->has( 'vs_users.security_bridge' ) ) {
            return $this->container->get( 'vs_users.security_bridge' )->getUser();
        }

        return $this->getUser();
    }
    
    protected function _getDoctrine(): ManagerRegistry
    {
        if ( \method_exists( $this, 'getDoctrine' ) ) {
            return $this->getDoctrine();
        } else {
            return $this->doctrine;
        }
    }
}
