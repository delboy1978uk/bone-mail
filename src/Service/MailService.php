<?php declare(strict_types=1);

namespace Bone\Mail\Service;

use Bone\Server\SiteConfigAwareInterface;
use Bone\Server\Traits\HasSiteConfigTrait;
use Bone\View\Traits\HasViewTrait;
use Bone\View\ViewAwareInterface;
use Bone\Mail\EmailMessage;
use Symfony\Component\Mailer\Mailer;

class MailService implements SiteConfigAwareInterface, ViewAwareInterface
{

    use HasSiteConfigTrait;
    use HasViewTrait;

    private Mailer $mailer;

    public function setMailer(Mailer $mailer): void
    {
        $this->mailer = $mailer;
    }

    private function renderEmail(string $template, array $data): string
    {
        return $this->view->render($template, $data);
    }

    public function sendEmail(EmailMessage $message): bool
    {
        $config = $this->getSiteConfig();
        $message->setFrom($config->getServerEmail(), $config->getCompany());
        $body = $this->renderEmail($message->getTemplate(), $message->getViewData());
        $message->html($body);
        $this->mailer->send($message);

        return true;
    }
}
