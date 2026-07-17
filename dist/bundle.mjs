console.log("Imupdated! !!!");
window.Alpine ? Alpine.data("aggregatesTableComponent", () => ({
  init() {
    console.log("===== AGGREGATES COMPONENT INIT =====");
  }
})) : console.log("===== ALPINE DOES NOT EXIST =====");
