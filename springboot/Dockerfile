FROM maven:3.9-eclipse-temurin-21 AS build
WORKDIR /app
COPY pom.xml .
COPY src src
RUN mvn -B package -DskipTests && cp target/*.jar /app/api.jar

# Keep the build tools out of the runtime image.
FROM eclipse-temurin:21-jre
WORKDIR /app
COPY --from=build /app/api.jar .
EXPOSE 8080
ENTRYPOINT ["java", "-jar", "/app/api.jar"]
