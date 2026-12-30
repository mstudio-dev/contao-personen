<?php

declare(strict_types=1);

namespace Mstudio\ContaoPersonenBundle\Controller\FrontendModule;

use Contao\CoreBundle\Controller\FrontendModule\AbstractFrontendModuleController;
use Contao\CoreBundle\DependencyInjection\Attribute\AsFrontendModule;
use Contao\CoreBundle\Twig\FragmentTemplate;
use Contao\FilesModel;
use Contao\ModuleModel;
use Contao\PageModel;
use Contao\Pagination;
use Contao\StringUtil;
use Doctrine\DBAL\Connection;
use Mstudio\ContaoPersonenBundle\Person\ContactData;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

#[AsFrontendModule(type: 'person_list', category: 'person', template: 'frontend_module/person_list')]
final class PersonListController extends AbstractFrontendModuleController
{
    public function __construct(
        private readonly Connection $connection,
    ) {
    }

    protected function getResponse(FragmentTemplate $template, ModuleModel $model, Request $request): Response
    {
        $selectedGroups = array_values(array_filter(
            array_map('intval', StringUtil::deserialize($model->person_groups, true)),
            static fn (int $id): bool => $id > 0
        ));

        if ([] === $selectedGroups) {
            $template->set('items', []);
            $template->set('empty', true);
            $template->set('pagination', '');

            return $template->getResponse();
        }

        // `groups` ist in MySQL 8 ein reserviertes Wort und muss maskiert werden
        $groupConditions = [];
        $params = [];
        foreach ($selectedGroups as $i => $groupId) {
            $key = 'grp_' . $i;
            $groupConditions[] = '`groups` LIKE :' . $key;
            $params[$key] = '%:"' . $groupId . '"%';
        }

        $where = '(' . implode(' OR ', $groupConditions) . ") AND (disable = '' OR disable = '0' OR disable IS NULL)";
        $orderBy = $this->getSorting((string) ($model->person_sortBy ?: 'lastname_asc'));

        $total = (int) $this->connection->fetchOne(
            'SELECT COUNT(*) FROM tl_member WHERE ' . $where,
            $params
        );

        $perPage = max(0, (int) $model->person_perPage);
        $page = max(1, $request->query->getInt('page', 1));
        $offset = $perPage > 0 ? ($page - 1) * $perPage : 0;

        // Nur im Modul freigegebene Kontaktfelder laden
        $contactFields = ContactData::getEnabledFields($model->person_contactFields);
        $columns = [
            'id', 'firstname', 'lastname', 'academicTitle', 'qualification', 'position', 'profileImage',
            ...$contactFields,
        ];

        $sql = 'SELECT ' . implode(', ', $columns) . ' '
            . 'FROM tl_member WHERE ' . $where . ' ORDER BY ' . $orderBy;

        if ($perPage > 0) {
            $sql .= sprintf(' LIMIT %d OFFSET %d', $perPage, $offset);
        }

        $rows = $this->connection->fetchAllAssociative($sql, $params);

        // Zielseite für Detailansicht (jumpTo, sonst aktuelle Seite)
        $baseDetailUrl = $request->getPathInfo();
        if (!empty($model->jumpTo)) {
            $targetPage = PageModel::findByPk((int) $model->jumpTo);
            if (null !== $targetPage) {
                $baseDetailUrl = $targetPage->getFrontendUrl();
            }
        }
        $separator = str_contains($baseDetailUrl, '?') ? '&' : '?';

        $items = [];
        foreach ($rows as $row) {
            $profileImagePath = null;
            if (!empty($row['profileImage'])) {
                $fileModel = FilesModel::findByUuid($row['profileImage']);
                $profileImagePath = $fileModel?->path;
            }

            $row['profileImagePath'] = $profileImagePath;
            $row['detailUrl'] = $baseDetailUrl . $separator . 'show=' . (int) $row['id'];
            $row['contact'] = ContactData::fromRow($row, $contactFields);
            $items[] = $row;
        }

        $paginationHtml = '';
        if ($perPage > 0 && $total > $perPage) {
            $pagination = new Pagination($total, $perPage, 7, 'page');
            $paginationHtml = $pagination->generate();
        }

        $template->set('items', $items);
        $template->set('empty', [] === $items);
        $template->set('img_size', StringUtil::deserialize($model->imgSize, true));
        $template->set('pagination', $paginationHtml);

        return $template->getResponse();
    }

    private function getSorting(string $sortBy): string
    {
        return match ($sortBy) {
            // Personen ohne Reihenfolge (0) stehen hinter den sortierten
            'custom' => 'personSorting = 0, personSorting ASC, lastname ASC, firstname ASC, id ASC',
            'lastname_desc' => 'lastname DESC, firstname DESC',
            'firstname_asc' => 'firstname ASC, lastname ASC',
            'firstname_desc' => 'firstname DESC, lastname DESC',
            'dateAdded_asc' => 'dateAdded ASC',
            'dateAdded_desc' => 'dateAdded DESC',
            default => 'lastname ASC, firstname ASC',
        };
    }
}
