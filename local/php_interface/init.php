<?php
use Bitrix\Main\EventManager;
use Bitrix\Sale;

EventManager::getInstance()->addEventHandler(
  'sale',
  'OnSaleOrderBeforeSaved',
  'checkInstallmentPayment'
);

function checkInstallmentPayment(\Bitrix\Main\Event $event) {
  $order = $event->getParameter("ENTITY");
  $paymentCollection = $order->getPaymentCollection();

  foreach ($paymentCollection as $payment) {
    // 10 - это ID платёжной системы "Рассрочка"
    if ($payment->getPaymentSystemId() == 10) {
      $basket = $order->getBasket();

      foreach ($basket as $basketItem) {
        $basketItem->setField('DISCOUNT_PRICE', 0);
        $basketItem->setField('CUSTOM_PRICE', 'Y');
        $basketItem->setField('PRICE', $basketItem->getBasePrice());
      }
    }
  }
}