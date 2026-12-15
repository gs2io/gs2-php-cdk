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
namespace Gs2Cdk\StateMachine\Model\Options;
use Gs2Cdk\Core\Model\TransactionSetting;
use Gs2Cdk\StateMachine\Model\TransactionSettingV2;
use Gs2Cdk\Core\Model\ScriptSetting;
use Gs2Cdk\Core\Model\LogSetting;
use Gs2Cdk\StateMachine\Model\Enums\NamespaceSupportSpeculativeExecution;

class NamespaceOptions {
    public ?string $description;
    public ?NamespaceSupportSpeculativeExecution $supportSpeculativeExecution;
    /** @deprecated */
    public ?TransactionSetting $transactionSetting;
    public ?TransactionSettingV2 $transactionSettingV2;
    public ?ScriptSetting $startScript;
    public ?ScriptSetting $passScript;
    public ?ScriptSetting $errorScript;
    public ?int $lowestStateMachineVersion;
    public ?bool $allowDeleteStatus;
    public ?LogSetting $logSetting;
    
    public function __construct(
        ?string $description = null,
        ?NamespaceSupportSpeculativeExecution $supportSpeculativeExecution = null,
        ?TransactionSetting $transactionSetting = null,
        ?TransactionSettingV2 $transactionSettingV2 = null,
        ?ScriptSetting $startScript = null,
        ?ScriptSetting $passScript = null,
        ?ScriptSetting $errorScript = null,
        ?int $lowestStateMachineVersion = null,
        ?bool $allowDeleteStatus = null,
        ?LogSetting $logSetting = null,
    ) {
        $this->description = $description;
        $this->supportSpeculativeExecution = $supportSpeculativeExecution;
        $this->transactionSetting = $transactionSetting;
        $this->transactionSettingV2 = $transactionSettingV2;
        $this->startScript = $startScript;
        $this->passScript = $passScript;
        $this->errorScript = $errorScript;
        $this->lowestStateMachineVersion = $lowestStateMachineVersion;
        $this->allowDeleteStatus = $allowDeleteStatus;
        $this->logSetting = $logSetting;
    }}

