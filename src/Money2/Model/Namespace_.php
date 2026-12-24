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
namespace Gs2Cdk\Money2\Model;

use Gs2Cdk\Core\Model\CdkResource;
use Gs2Cdk\Core\Model\Stack;
use Gs2Cdk\Core\Func\GetAttr;
use Gs2Cdk\Core\Model\TransactionSetting;
use Gs2Cdk\Money2\Model\TransactionSettingV2;
use Gs2Cdk\Money2\Model\PlatformSetting;
use Gs2Cdk\Core\Model\ScriptSetting;
use Gs2Cdk\Core\Model\NotificationSetting;
use Gs2Cdk\Core\Model\LogSetting;

use Gs2Cdk\Money2\Ref\NamespaceRef;
use Gs2Cdk\Money2\Model\CurrentMasterData;
use Gs2Cdk\Money2\Model\StoreContentModel;
use Gs2Cdk\Money2\Model\StoreSubscriptionContentModel;
use Gs2Cdk\Money2\Model\Enums\NamespaceCurrencyUsagePriority;

use Gs2Cdk\Money2\Model\Options\NamespaceOptions;

class Namespace_ extends CdkResource {
    private Stack $stack;
    private string $name;
    private NamespaceCurrencyUsagePriority $currencyUsagePriority;
    private bool $sharedFreeCurrency;
    private PlatformSetting $platformSetting;
    private ?string $description = null;
    /** @deprecated */
    private ?TransactionSetting $transactionSetting = null;
    private ?TransactionSettingV2 $transactionSettingV2 = null;
    private ?ScriptSetting $depositBalanceScript = null;
    private ?ScriptSetting $withdrawBalanceScript = null;
    private ?ScriptSetting $verifyReceiptScript = null;
    private ?string $subscribeScript = null;
    private ?string $renewScript = null;
    private ?string $unsubscribeScript = null;
    private ?ScriptSetting $takeOverScript = null;
    private ?string $refundScript = null;
    private ?NotificationSetting $changeSubscriptionStatusNotification = null;
    private ?LogSetting $logSetting = null;

    public function __construct(
        Stack $stack,
        string $name,
        NamespaceCurrencyUsagePriority $currencyUsagePriority,
        bool $sharedFreeCurrency,
        PlatformSetting $platformSetting,
        ?NamespaceOptions $options = null,
    ) {
        parent::__construct(
            "Money2_Namespace_" . $name
        );

        $this->stack = $stack;
        $this->name = $name;
        $this->currencyUsagePriority = $currencyUsagePriority;
        $this->sharedFreeCurrency = $sharedFreeCurrency;
        $this->platformSetting = $platformSetting;
        $this->description = $options?->description ?? null;
        $this->transactionSetting = $options?->transactionSetting ?? null;
        $this->transactionSettingV2 = $options?->transactionSettingV2 ?? null;
        $this->depositBalanceScript = $options?->depositBalanceScript ?? null;
        $this->withdrawBalanceScript = $options?->withdrawBalanceScript ?? null;
        $this->verifyReceiptScript = $options?->verifyReceiptScript ?? null;
        $this->subscribeScript = $options?->subscribeScript ?? null;
        $this->renewScript = $options?->renewScript ?? null;
        $this->unsubscribeScript = $options?->unsubscribeScript ?? null;
        $this->takeOverScript = $options?->takeOverScript ?? null;
        $this->refundScript = $options?->refundScript ?? null;
        $this->changeSubscriptionStatusNotification = $options?->changeSubscriptionStatusNotification ?? null;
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
        return "GS2::Money2::Namespace";
    }

    public function properties(
    ): array {
        $properties = [];

        if ($this->name != null) {
            $properties["Name"] = $this->name;
        }
        if ($this->currencyUsagePriority != null) {
            $properties["CurrencyUsagePriority"] = $this->currencyUsagePriority;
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
        if ($this->sharedFreeCurrency != null) {
            $properties["SharedFreeCurrency"] = $this->sharedFreeCurrency;
        }
        if ($this->platformSetting != null) {
            $properties["PlatformSetting"] = $this->platformSetting?->properties(
            );
        }
        if ($this->depositBalanceScript != null) {
            $properties["DepositBalanceScript"] = $this->depositBalanceScript?->properties(
            );
        }
        if ($this->withdrawBalanceScript != null) {
            $properties["WithdrawBalanceScript"] = $this->withdrawBalanceScript?->properties(
            );
        }
        if ($this->verifyReceiptScript != null) {
            $properties["VerifyReceiptScript"] = $this->verifyReceiptScript?->properties(
            );
        }
        if ($this->subscribeScript != null) {
            $properties["SubscribeScript"] = $this->subscribeScript;
        }
        if ($this->renewScript != null) {
            $properties["RenewScript"] = $this->renewScript;
        }
        if ($this->unsubscribeScript != null) {
            $properties["UnsubscribeScript"] = $this->unsubscribeScript;
        }
        if ($this->takeOverScript != null) {
            $properties["TakeOverScript"] = $this->takeOverScript?->properties(
            );
        }
        if ($this->refundScript != null) {
            $properties["RefundScript"] = $this->refundScript;
        }
        if ($this->changeSubscriptionStatusNotification != null) {
            $properties["ChangeSubscriptionStatusNotification"] = $this->changeSubscriptionStatusNotification?->properties(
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
        array $storeContentModels,
        array $storeSubscriptionContentModels,
    ): Namespace_ {
        (new CurrentMasterData(
            $this->stack,
            $this->name,
            $storeContentModels,
            $storeSubscriptionContentModels,
        ))->addDependsOn(
            $this,
        );
        return $this;
    }
}
