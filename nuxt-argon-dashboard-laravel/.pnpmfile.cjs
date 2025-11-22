module.exports = {
  hooks: {
    readPackage(pkg, context) {
      // Permitir scripts de build para pacotes específicos
      const allowedPackages = ['esbuild', 'vue-demi', '@parcel/watcher', 'unrs-resolver'];
      if (allowedPackages.includes(pkg.name)) {
        // Não remover scripts de build
        return pkg;
      }
      return pkg;
    }
  }
};

