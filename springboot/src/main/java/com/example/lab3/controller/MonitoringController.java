package com.example.lab3.controller;

import net.logstash.logback.argument.StructuredArguments;
import org.slf4j.Logger;
import org.slf4j.LoggerFactory;
import org.springframework.web.bind.annotation.GetMapping;
import org.springframework.web.bind.annotation.RestController;

@RestController
class MonitoringController {
    private static final Logger log = LoggerFactory.getLogger(MonitoringController.class);

    @GetMapping("/api/demo/failure")
    void failure() {
        var error = new NullPointerException("Forced monitoring failure");
        log.error("Forced monitoring failure {}", StructuredArguments.keyValue("status", 500), error);
        throw error;
    }
}
