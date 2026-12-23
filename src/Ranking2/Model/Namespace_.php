<?php
/*
 * Copyright 2016- Game Server Services, Inc. or its affiliates. All Rights
 * Reserved.
 *
 * Licensed under the Apache License, Version 2.0 (the "License").
 * You may not use this file except in compliance with the License.
 * A copy of the License is located at
 *
 *  http://www.apache.org/licenses/LICENSE-2.0
 *
 * or in the "license" file accompanying this file. This file is distributed
 * on an "AS IS" BASIS, WITHOUT WARRANTIES OR CONDITIONS OF ANY KIND, either
 * express or implied. See the License for the specific language governing
 * permissions and limitations under the License.
 */
namespace Gs2Cdk\Ranking2\Model;

use Gs2Cdk\Core\Model\CdkResource;
use Gs2Cdk\Core\Model\Stack;
use Gs2Cdk\Core\Func\GetAttr;
use Gs2Cdk\Core\Model\TransactionSetting;
use Gs2Cdk\Ranking2\Model\TransactionSettingV2;
use Gs2Cdk\Core\Model\ScriptSetting;
use Gs2Cdk\Core\Model\LogSetting;

use Gs2Cdk\Ranking2\Ref\NamespaceRef;
use Gs2Cdk\Ranking2\Model\CurrentMasterData;
use Gs2Cdk\Ranking2\Model\GlobalRankingModel;
use Gs2Cdk\Ranking2\Model\ClusterRankingModel;
use Gs2Cdk\Ranking2\Model\SubscribeRankingModel;

use Gs2Cdk\Ranking2\Model\Options\NamespaceOptions;

class Namespace_ extends CdkResource {
    private Stack $stack;
    private string $name;
    private ?string $description = null;
    /** @deprecated */
    private ?TransactionSetting $transactionSetting = null;
    private ?TransactionSettingV2 $transactionSettingV2 = null;
    private ?ScriptSetting $putGlobalRankingScoreScript = null;
    private ?ScriptSetting $putClusterRankingScoreScript = null;
    private ?ScriptSetting $putSubscribeRankingScoreScript = null;
    private ?LogSetting $logSetting = null;

    public function __construct(
        Stack $stack,
        string $name,
        ?NamespaceOptions $options = null,
    ) {
        parent::__construct(
            "Ranking2_Namespace_" . $name
        );

        $this->stack = $stack;
        $this->name = $name;
        $this->description = $options?->description ?? null;
        $this->transactionSetting = $options?->transactionSetting ?? null;
        $this->transactionSettingV2 = $options?->transactionSettingV2 ?? null;
        $this->putGlobalRankingScoreScript = $options?->putGlobalRankingScoreScript ?? null;
        $this->putClusterRankingScoreScript = $options?->putClusterRankingScoreScript ?? null;
        $this->putSubscribeRankingScoreScript = $options?->putSubscribeRankingScoreScript ?? null;
        $this->logSetting = $options?->logSetting ?? null;
        $stack->addResource(
            $this,
        );
    }


    public function alternateKeys(
    ) {
        return "name";
    }

    public function resourceType(
    ): string {
        return "GS2::Ranking2::Namespace";
    }

    public function properties(
    ): array {
        $properties = [];

        if ($this->name != null) {
            $properties["Name"] = $this->name;
        }
        if ($this->description != null) {
            $properties["Description"] = $this->description;
        }
        if ($this->transactionSetting != null) {
            $properties["TransactionSetting"] = $this->transactionSetting?->properties(
            );
        }
        if ($this->transactionSettingV2 != null) {
            $properties["TransactionSettingV2"] = $this->transactionSettingV2?->properties(
            );
        }
        if ($this->putGlobalRankingScoreScript != null) {
            $properties["PutGlobalRankingScoreScript"] = $this->putGlobalRankingScoreScript?->properties(
            );
        }
        if ($this->putClusterRankingScoreScript != null) {
            $properties["PutClusterRankingScoreScript"] = $this->putClusterRankingScoreScript?->properties(
            );
        }
        if ($this->putSubscribeRankingScoreScript != null) {
            $properties["PutSubscribeRankingScoreScript"] = $this->putSubscribeRankingScoreScript?->properties(
            );
        }
        if ($this->logSetting != null) {
            $properties["LogSetting"] = $this->logSetting?->properties(
            );
        }

        return $properties;
    }

    public function ref(
    ): NamespaceRef {
        return (new NamespaceRef(
            $this->name,
        ));
    }

    public function getAttrNamespaceId(
    ): GetAttr {
        return (new GetAttr(
            $this,
            "Item.NamespaceId",
            null,
        ));
    }

    public function masterData(
        array $globalRankingModels,
        array $clusterRankingModels,
        array $subscribeRankingModels,
    ): Namespace_ {
        (new CurrentMasterData(
            $this->stack,
            $this->name,
            $globalRankingModels,
            $clusterRankingModels,
            $subscribeRankingModels,
        ))->addDependsOn(
            $this,
        );
        return $this;
    }
}
