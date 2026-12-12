package com.example.lab3.controller;

import com.example.lab3.dto.ProductDto;
import com.example.lab3.service.ProductService;
import org.junit.jupiter.api.Test;
import org.springframework.beans.factory.annotation.Autowired;
import org.springframework.boot.test.autoconfigure.web.servlet.WebMvcTest;
import org.springframework.boot.test.mock.mockito.MockBean;
import org.springframework.test.web.servlet.MockMvc;

import java.math.BigDecimal;

import static org.mockito.Mockito.when;
import static org.springframework.test.web.servlet.request.MockMvcRequestBuilders.get;
import static org.springframework.test.web.servlet.result.MockMvcResultMatchers.*;

@WebMvcTest(controllers = ProductController.class, properties = "API_KEY=test-key")
class ProductControllerTest {
    @Autowired
    private MockMvc mvc;

    @MockBean
    private ProductService products;

    @Test
    void priceRequiresKeyAndReturnsProductPrice() throws Exception {
        when(products.findById(1L)).thenReturn(new ProductDto(1L, "Monitor", new BigDecimal("19.95"), 1L, "Tech"));
        mvc.perform(get("/api/products/1/price")).andExpect(status().isUnauthorized());
        mvc.perform(get("/api/products/1/price").header("X-API-Key", "test-key"))
                .andExpect(status().isOk())
                .andExpect(jsonPath("$.price").value(19.95));
    }
}
