<?php

declare(strict_types=1);

namespace Mstudio\ContaoPersonenBundle\Controller\FrontendModule;

use Contao\CoreBundle\Controller\FrontendModule\AbstractFrontendModuleController;
use Contao\CoreBundle\DependencyInjection\Attribute\AsFrontendModule;
use Contao\CoreBundle\Twig\FragmentTemplate;
use Contao\FilesModel;
use Contao\ModuleModel;
use Contao\StringUtil;
use Doctrine\DBAL\Connection;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

#[AsFrontendModule(type: 'person_reader', category: 'person', template: 'frontend_module/person_reader')]
final class PersonReaderController extends AbstractFrontendModuleController
{
    public function __construct(
        private readonly Connection $connection,
    ) {
    }

    protected function getResponse(FragmentTemplate $template, ModuleModel $model, Request $request): Response
    {
        $personId = $request->query->getInt('show', 0);

        if ($personId <= 0) {
            return new Response('');
        }

        // Bewusst explizite Spaltenliste — niemals Passwort-Hashes, 2FA-Secrets oder Privatdaten aus tl_member laden
        $sql = 'SELECT id, firstname, lastname, academicTitle, qualification, position, '
            . 'profileImage, heroImage, intro, vita, email, groups '
            . "FROM tl_member WHERE id = :id AND (disable = '' OR disable = '0' OR disable IS NULL)";

        $data = $this->connection->fetchAssociative($sql, ['id' => $personId]);

        if (false === $data) {
            return new Response('');
        }

        // Optionaler Gruppen-Filter: verhindert, dass beliebige Mitglieder per ?show=ID abgefragt werden
        $allowedGroups = array_values(array_filter(
            array_map('intval', StringUtil::deserialize($model->person_groups, true)),
            static fn (int $id): bool => $id > 0
        ));

        if ([] !== $allowedGroups) {
            $memberGroups = array_map('intval', StringUtil::deserialize($data['groups'] ?? null, true));
            if ([] === array_intersect($allowedGroups, $memberGroups)) {
                return new Response('');
            }
        }

        unset($data['groups']);

        $data['profileImagePath'] = null;
        if (!empty($data['profileImage'])) {
            $fileModel = FilesModel::findByUuid($data['profileImage']);
            $data['profileImagePath'] = $fileModel?->path;
        }

        $data['heroImagePath'] = null;
        if (!empty($data['heroImage'])) {
            $fileModel = FilesModel::findByUuid($data['heroImage']);
            $data['heroImagePath'] = $fileModel?->path;
        }

        $template->set('person', $data);
        $template->set('img_size', StringUtil::deserialize($model->imgSize, true));

        return $template->getResponse();
    }
}
