<?php

class SecurePipelineGenerator {
    private $pipelineConfig;
    private $securityConfig;

    public function __construct($pipelineConfig, $securityConfig) {
        $this->pipelineConfig = $pipelineConfig;
        $this->securityConfig = $securityConfig;
    }

    public function generatePipeline() {
        $pipelineCode = '';
        $pipelineCode .= $this->generatePipelineHeader();
        $pipelineCode .= $this->generateSourceCodeCheckout();
        $pipelineCode .= $this->generateBuildStep();
        $pipelineCode .= $this->generateSecurityScanningStep();
        $pipelineCode .= $this->generateDeploymentStep();
        $pipelineCode .= $this->generatePipelineFooter();

        return $pipelineCode;
    }

    private function generatePipelineHeader() {
        return 'pipeline {' . PHP_EOL;
    }

    private function generateSourceCodeCheckout() {
        return '    stage(\'Checkout\') {
        git \'https://github.com/mycompany/myrepo.git\'
    }
' . PHP_EOL;
    }

    private function generateBuildStep() {
        return '    stage(\'Build\') {
        sh \'make all\'
    }
' . PHP_EOL;
    }

    private function generateSecurityScanningStep() {
        $securityTools = array(
            'snyk',
            'sonarqube',
            'dependency-check',
        );

        $securityScanningCode = '    stage(\'Security Scanning\') {
';
        foreach ($securityTools as $tool) {
            $securityScanningCode .= '        sh \'' . $tool . '\' '. PHP_EOL;
        }
        $securityScanningCode .= '    }
' . PHP_EOL;

        return $securityScanningCode;
    }

    private function generateDeploymentStep() {
        return '    stage(\'Deploy\') {
        sh \'deploy_to_prod.sh\'
    }
' . PHP_EOL;
    }

    private function generatePipelineFooter() {
        return '}';
    }
}

// Test case
$pipelineConfig = array(
    'stages' => array(
        'Checkout',
        'Build',
        'Security Scanning',
        'Deploy',
    ),
);

$securityConfig = array(
    'tools' => array(
        'snyk',
        'sonarqube',
        'dependency-check',
    ),
);

$generator = new SecurePipelineGenerator($pipelineConfig, $securityConfig);
$generatedPipeline = $generator->generatePipeline();

echo $generatedPipeline;

?>